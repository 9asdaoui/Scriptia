<?php

namespace App\Http\Controllers;

use App\Models\Ebook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $cartItems = [];
        $total = 0;
        
        if (!empty($cart)) {
            $ebookIds = array_keys($cart);
            $ebooks = Ebook::whereIn('id', $ebookIds)
                ->where('is_active', true)
                ->get()
                ->keyBy('id');
                
            foreach ($cart as $ebookId => $quantity) {
                if (isset($ebooks[$ebookId])) {
                    $ebook = $ebooks[$ebookId];
                    $subtotal = $ebook->price * $quantity;
                    $cartItems[] = [
                        'ebook' => $ebook,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal
                    ];
                    $total += $subtotal;
                }
            }
        }
        
        return view('customer.cart', compact('cartItems', 'total'));
    }
    
    public function add(Request $request, Ebook $ebook)
    {
        if (!$ebook->is_active) {
            return response()->json(['error' => 'Product not available'], 400);
        }
        
        $cart = Session::get('cart', []);
        $cart[$ebook->id] = ($cart[$ebook->id] ?? 0) + 1;
        Session::put('cart', $cart);
        
        return response()->json([
            'success' => true,
            'message' => 'Product added to cart',
            'cartCount' => array_sum($cart)
        ]);
    }
    
    public function update(Request $request, Ebook $ebook)
    {
        $quantity = max(1, (int)$request->quantity);
        $cart = Session::get('cart', []);
        
        if (isset($cart[$ebook->id])) {
            $cart[$ebook->id] = $quantity;
            Session::put('cart', $cart);
        }
        
        return redirect()->route('cart.index');
    }
    
    public function remove(Ebook $ebook)
    {
        $cart = Session::get('cart', []);
        unset($cart[$ebook->id]);
        Session::put('cart', $cart);
        
        return redirect()->route('cart.index');
    }
}
