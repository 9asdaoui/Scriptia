<?php

namespace App\Http\Controllers;

use App\Models\Ebook;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Webhook;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Mail\OrderConfirmation;
use App\Mail\OrderConfirmationQueued;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;

class CheckoutController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function index(Request $request)
    {
        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $ebooks = Ebook::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get();

        $total = $ebooks->sum(function($ebook) use ($cart) {
            $quantity = is_array($cart[$ebook->id]) ? $cart[$ebook->id]['quantity'] : $cart[$ebook->id];
            return $ebook->price * $quantity;
        });

        // Check if user already owns any of these ebooks
        $ownedEbooks = Download::where('user_id', Auth::id())
            ->whereIn('ebook_id', $ebooks->pluck('id'))
            ->pluck('ebook_id')
            ->toArray();

        if (!empty($ownedEbooks)) {
            $ownedTitles = $ebooks->whereIn('id', $ownedEbooks)->pluck('title')->join(', ');
            return redirect()->route('cart.index')
                ->with('error', "You already own: {$ownedTitles}");
        }

        return view('checkout.index', compact('ebooks', 'cart', 'total'));
    }

    public function processStripe(Request $request)
    {
        $request->validate([
            'stripeToken' => 'required|string',
            'terms_accepted' => 'required|accepted',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            ActivityLog::logActivity(
                'payment',
                'Stripe checkout attempted with empty cart',
                Auth::id(),
                [],
                'warning'
            );
            
            return redirect()->route('cart.index')
                ->with('error', 'Cart is empty');
        }

        try {
            DB::beginTransaction();

            // Calculate total and create order
            $ebooks = Ebook::whereIn('id', array_keys($cart))->where('is_active', true)->get();
            $total = $ebooks->sum(function($ebook) use ($cart) {
                $quantity = is_array($cart[$ebook->id]) ? $cart[$ebook->id]['quantity'] : $cart[$ebook->id];
                return $ebook->price * $quantity;
            });

            // Log payment attempt
            ActivityLog::logActivity(
                'payment',
                'Stripe payment initiated',
                Auth::id(),
                [
                    'amount' => $total,
                    'currency' => 'usd',
                    'ebook_count' => count($ebooks),
                    'stripe_token' => substr($request->stripeToken, 0, 10) . '...'
                ]
            );

            // Create charge using the token
            $charge = \Stripe\Charge::create([
                'amount' => $total * 100, // Convert to cents
                'currency' => 'usd',
                'source' => $request->stripeToken,
                'description' => 'E-book purchase - Order for ' . Auth::user()->email,
            ]);

            $order = $this->createOrder($ebooks, $cart, $total, 'stripe', $charge->id);
            session()->forget('cart');
            
            // Log successful payment
            ActivityLog::logActivity(
                'payment',
                'Stripe payment completed successfully',
                Auth::id(),
                [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'amount' => $total,
                    'charge_id' => $charge->id
                ]
            );
            
            Log::info('Stripe payment successful', [
                'user_id' => Auth::id(),
                'order_id' => $order->id,
                'amount' => $total,
                'charge_id' => $charge->id,
                'ip' => $request->ip()
            ]);
            
            DB::commit();
            return redirect()->route('checkout.success', ['order' => $order->id]);

        } catch (\Stripe\Exception\CardException $e) {
            DB::rollback();
            
            ActivityLog::logActivity(
                'payment',
                'Stripe payment failed - Card error',
                Auth::id(),
                [
                    'error_code' => $e->getError()->code,
                    'error_message' => $e->getError()->message,
                    'amount' => $total ?? 0
                ],
                'error'
            );
            
            Log::error('Stripe card error', [
                'user_id' => Auth::id(),
                'error_code' => $e->getError()->code,
                'error_message' => $e->getError()->message,
                'ip' => $request->ip()
            ]);
            
            return redirect()->route('checkout.index')
                ->with('error', 'Payment failed: ' . $e->getError()->message);
        } catch (\Exception $e) {
            DB::rollback();
            
            ActivityLog::logActivity(
                'payment',
                'Stripe payment failed - System error',
                Auth::id(),
                [
                    'error_message' => $e->getMessage(),
                    'amount' => $total ?? 0
                ],
                'error'
            );
            
            Log::error('Stripe payment system error', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'ip' => $request->ip()
            ]);
            
            return redirect()->route('checkout.index')
                ->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function processPayPal(Request $request)
    {
        $request->validate([
            'terms_accepted' => 'required|accepted',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Cart is empty');
        }

        try {
            $provider = new PayPalClient;
            
            // Get PayPal configuration
            $paypalConfig = config('paypal');
            
            // Validate configuration
            if (empty($paypalConfig['client_id'])) {
                throw new \Exception('PayPal client_id is not configured. Please check your environment variables.');
            }
            
            if (empty($paypalConfig['client_secret'])) {
                throw new \Exception('PayPal client_secret is not configured. Please check your environment variables.');
            }
            
            $provider->setApiCredentials($paypalConfig);
            
            ActivityLog::logActivity(
                'payment',
                'PayPal initialization started',
                Auth::id(),
                [
                    'mode' => $paypalConfig['mode'],
                    'client_id_present' => !empty($paypalConfig['client_id']),
                    'client_secret_present' => !empty($paypalConfig['client_secret'])
                ]
            );
            
            $paypalToken = $provider->getAccessToken();

            $ebooks = Ebook::whereIn('id', array_keys($cart))->where('is_active', true)->get();
            $total = $ebooks->sum(function($ebook) use ($cart) {
                $quantity = is_array($cart[$ebook->id]) ? $cart[$ebook->id]['quantity'] : $cart[$ebook->id];
                return $ebook->price * $quantity;
            });

            $orderData = [
                "intent" => "CAPTURE",
                "application_context" => [
                    "return_url" => route('checkout.paypal.success'),
                    "cancel_url" => route('checkout.index'),
                ],
                "purchase_units" => [[
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => number_format($total, 2, '.', '')
                    ]
                ]]
            ];
            
            $response = $provider->createOrder($orderData);

            if (isset($response['id']) && $response['id'] != null) {
                foreach ($response['links'] as $links) {
                    if ($links['rel'] == 'approve') {
                        ActivityLog::logActivity(
                            'payment',
                            'PayPal payment initiated successfully',
                            Auth::id(),
                            [
                                'paypal_order_id' => $response['id'],
                                'amount' => $total,
                                'redirect_url' => $links['href']
                            ]
                        );
                        return redirect()->away($links['href']);
                    }
                }
            }
            
            // Log detailed failure information
            Log::error('PayPal Order Creation Failed', [
                'response' => $response,
                'user_id' => Auth::id(),
                'cart_total' => $total
            ]);
            
            ActivityLog::logActivity(
                'payment',
                'PayPal payment initialization failed',
                Auth::id(),
                [
                    'response' => $response,
                    'amount' => $total
                ],
                'error'
            );

            return redirect()->route('checkout.index')
                ->with('error', 'PayPal payment initialization failed. Please try again or contact support.');

        } catch (\Exception $e) {
            Log::error('PayPal Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);
            
            ActivityLog::logActivity(
                'payment',
                'PayPal payment error: ' . $e->getMessage(),
                Auth::id(),
                [
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ],
                'error'
            );
            
            return redirect()->route('checkout.index')
                ->with('error', 'PayPal error: ' . $e->getMessage());
        }
    }

    public function paypalSuccess(Request $request)
    {
        try {
            $provider = new PayPalClient;
            $provider->setApiCredentials(config('paypal'));
            $provider->getAccessToken();
            $response = $provider->capturePaymentOrder($request['token']);

            if (isset($response['status']) && $response['status'] == 'COMPLETED') {
                DB::beginTransaction();

                $cart = session('cart', []);
                $ebooks = Ebook::whereIn('id', array_keys($cart))->where('is_active', true)->get();
                $total = $ebooks->sum(function($ebook) use ($cart) {
                    $quantity = is_array($cart[$ebook->id]) ? $cart[$ebook->id]['quantity'] : $cart[$ebook->id];
                    return $ebook->price * $quantity;
                });

                $order = $this->createOrder($ebooks, $cart, $total, 'paypal', $response['id']);
                session()->forget('cart');
                
                DB::commit();
                return redirect()->route('checkout.success', ['order' => $order->id]);
            }

            return redirect()->route('checkout.index')
                ->with('error', 'PayPal payment was not completed');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('checkout.index')
                ->with('error', 'PayPal error: ' . $e->getMessage());
        }
    }

    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('checkout.success', compact('order'));
    }

    private function createOrder($ebooks, $cart, $total, $paymentMethod, $transactionId)
    {
        $user = Auth::user();
        
        // Create order
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'total_amount' => $total,
            'payment_status' => 'completed',
            'payment_method' => $paymentMethod,
            'payment_id' => $transactionId,
            'billing_name' => $user->name,
            'billing_email' => $user->email,
        ]);

        // Create order items and downloads
        foreach ($ebooks as $ebook) {
            $quantity = is_array($cart[$ebook->id]) ? $cart[$ebook->id]['quantity'] : $cart[$ebook->id];
            OrderItem::create([
                'order_id' => $order->id,
                'ebook_id' => $ebook->id,
                'quantity' => $quantity,
                'price' => $ebook->price,
            ]);

            // Create download record for each ebook
            Download::create([
                'user_id' => $user->id,
                'ebook_id' => $ebook->id,
                'order_id' => $order->id,
                'download_token' => Str::uuid(),
                'downloads_count' => 0,
                'max_downloads' => 5,
                'expires_at' => now()->addYear(),
            ]);
        }

        // Log order creation
        ActivityLog::logActivity(
            'order',
            'Order created successfully',
            $user->id,
            [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'total_amount' => $total,
                'payment_method' => $paymentMethod,
                'ebook_count' => count($ebooks),
                'transaction_id' => $transactionId,
                'ebooks' => $ebooks->pluck('title', 'id')->toArray()
            ]
        );

        // Send confirmation email using queue for better performance
        try {
            Mail::to($user->email)->queue(new OrderConfirmationQueued($order));
            
            ActivityLog::logActivity(
                'email',
                'Order confirmation email queued',
                $user->id,
                [
                    'order_id' => $order->id,
                    'recipient_email' => $user->email
                ]
            );
        } catch (\Exception $e) {
            Log::error('Failed to queue order confirmation email: ' . $e->getMessage());
            
            ActivityLog::logActivity(
                'email',
                'Order confirmation email queue failed',
                $user->id,
                [
                    'order_id' => $order->id,
                    'error' => $e->getMessage()
                ],
                'error'
            );
        }

        return $order;
    }
}
