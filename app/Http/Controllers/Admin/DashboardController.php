<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\Order;
use App\Models\User;
use App\Models\BlogPost;
use App\Models\Download;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get key metrics
        $totalUsers = User::count();
        $totalEbooks = Ebook::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('payment_status', 'completed')->sum('total_amount');

        // Recent activity
        $recentOrders = Order::with(['user', 'orderItems.ebook'])
            ->latest()
            ->limit(5)
            ->get();

        $recentUsers = User::where('is_admin', false)
            ->latest()
            ->limit(5)
            ->get();

        // Monthly revenue for chart
        $monthlyRevenue = Order::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->where('payment_status', 'completed')
            ->where('created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Top selling ebooks
        $topEbooks = Ebook::select('ebooks.*', DB::raw('COUNT(order_items.id) as sales_count'))
            ->join('order_items', 'ebooks.id', '=', 'order_items.ebook_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.payment_status', 'completed')
            ->groupBy('ebooks.id')
            ->orderBy('sales_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalEbooks', 
            'totalOrders',
            'totalRevenue',
            'recentOrders',
            'recentUsers',
            'monthlyRevenue',
            'topEbooks'
        ));
    }
}
