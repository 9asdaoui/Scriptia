<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Ebook;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'orderItems.ebook']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('billing_email', 'like', "%{$search}%")
                  ->orWhere('billing_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('payment_status', $request->get('status'));
        }

        // Payment method filter
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->get('payment_method'));
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        // Amount range filter
        if ($request->filled('amount_min')) {
            $query->where('total_amount', '>=', $request->get('amount_min'));
        }
        if ($request->filled('amount_max')) {
            $query->where('total_amount', '<=', $request->get('amount_max'));
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get summary statistics
        $totalOrders = Order::count();
        $completedOrders = Order::where('payment_status', 'completed')->count();
        $pendingOrders = Order::where('payment_status', 'pending')->count();
        $totalRevenue = Order::where('payment_status', 'completed')->sum('total_amount');
        $todaysOrders = Order::whereDate('created_at', today())->count();
        $monthlyRevenue = Order::where('payment_status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        return view('admin.orders.index', compact(
            'orders', 'totalOrders', 'completedOrders', 'pendingOrders', 
            'totalRevenue', 'todaysOrders', 'monthlyRevenue'
        ));
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order): View
    {
        $order->load([
            'user', 
            'orderItems.ebook.category'
        ]);

        // Calculate order statistics
        $totalItems = $order->orderItems->sum('quantity');
        $totalBooks = $order->orderItems->count();

        // Get related orders from the same user
        $userOrders = Order::where('user_id', $order->user_id)
            ->where('id', '!=', $order->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.orders.show', compact(
            'order', 'totalItems', 'totalBooks', 'userOrders'
        ));
    }

    /**
     * Show the form for editing the specified order.
     */
    public function edit(Order $order): View
    {
        $order->load(['user', 'orderItems.ebook']);
        
        $paymentStatuses = [
            'pending' => 'Pending',
            'completed' => 'Completed',
            'failed' => 'Failed',
            'cancelled' => 'Cancelled',
            'refunded' => 'Refunded'
        ];

        $paymentMethods = [
            'stripe' => 'Credit Card (Stripe)',
            'paypal' => 'PayPal'
        ];

        return view('admin.orders.edit', compact('order', 'paymentStatuses', 'paymentMethods'));
    }

    /**
     * Update the specified order in storage.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,completed,failed,cancelled,refunded',
            'payment_method' => 'nullable|in:stripe,paypal',
            'total_amount' => 'required|numeric|min:0',
            'order_number' => 'required|string|max:255',
            'billing_name' => 'required|string|max:255',
            'billing_email' => 'required|email|max:255',
        ]);

        // If status is being changed to completed, generate downloads if they don't exist
        if ($validated['payment_status'] === 'completed' && $order->payment_status !== 'completed') {
            $this->generateDownloadsForOrder($order);
        }

        $order->update($validated);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order updated successfully.');
    }

    /**
     * Update order status via AJAX.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,completed,failed,cancelled,refunded'
        ]);

        $oldStatus = $order->payment_status;
        $order->update(['payment_status' => $validated['status']]);

        // Generate downloads if status changed to completed
        if ($validated['status'] === 'completed' && $oldStatus !== 'completed') {
            $this->generateDownloadsForOrder($order);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully.',
            'new_status' => $validated['status']
        ]);
    }

    /**
     * Generate download links for completed orders.
     */
    private function generateDownloadsForOrder(Order $order): void
    {
        foreach ($order->orderItems as $item) {
            // Check if download already exists
            $existingDownload = Download::where('user_id', $order->user_id)
                ->where('ebook_id', $item->ebook_id)
                ->first();

            if (!$existingDownload) {
                Download::create([
                    'user_id' => $order->user_id,
                    'ebook_id' => $item->ebook_id,
                    'order_id' => $order->id,
                    'download_token' => Str::random(32),
                    'expires_at' => now()->addDays(30),
                    'download_count' => 0,
                    'max_downloads' => 5,
                ]);
            }
        }
    }

    /**
     * Generate downloads for a specific order (public endpoint).
     */
    public function generateDownloads(Order $order): RedirectResponse
    {
        $this->generateDownloadsForOrder($order);
        
        return redirect()->back()
            ->with('success', 'Download links generated successfully for this order.');
    }

    /**
     * Export orders to CSV.
     */
    public function exportCsv(Request $request)
    {
        $query = Order::with(['user', 'orderItems.ebook']);

        // Apply same filters as index
        if ($request->filled('status')) {
            $query->where('payment_status', $request->get('status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        $filename = 'orders_export_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Order Number', 'Customer Name', 'Customer Email', 'Order Date',
                'Payment Status', 'Payment Method', 'Total Amount', 'Items Count', 'Ebooks'
            ]);

            foreach ($orders as $order) {
                $ebooks = $order->orderItems->pluck('ebook.title')->join(', ');
                
                fputcsv($file, [
                    $order->order_number,
                    $order->user->name ?? $order->billing_name,
                    $order->user->email ?? $order->billing_email,
                    $order->created_at->format('Y-m-d H:i:s'),
                    ucfirst($order->payment_status),
                    ucfirst($order->payment_method ?? 'N/A'),
                    '$' . number_format($order->total_amount, 2),
                    $order->orderItems->count(),
                    $ebooks
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
