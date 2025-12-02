<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Order;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LogController extends Controller
{
    public function index(Request $request): View
    {
        $query = ActivityLog::with('user')->latest();

        // Filter by activity type
        if ($request->filled('type')) {
            $query->where('activity_type', $request->type);
        }

        // Filter by severity
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by description or user
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $logs = $query->paginate(50);

        // Get activity statistics
        $stats = [
            'total_logs' => ActivityLog::count(),
            'today_logs' => ActivityLog::whereDate('created_at', today())->count(),
            'failed_logins' => ActivityLog::where('activity_type', 'login')
                ->where('severity', 'error')
                ->whereDate('created_at', '>=', now()->subDays(7))
                ->count(),
            'recent_downloads' => ActivityLog::where('activity_type', 'download')
                ->whereDate('created_at', today())
                ->count(),
            'payment_failures' => ActivityLog::where('activity_type', 'payment')
                ->where('severity', 'error')
                ->whereDate('created_at', '>=', now()->subDays(7))
                ->count(),
        ];

        // Activity type options for filter
        $activityTypes = ActivityLog::distinct()->pluck('activity_type');
        $severityLevels = ['info', 'warning', 'error', 'critical'];

        return view('admin.logs.index', compact('logs', 'stats', 'activityTypes', 'severityLevels'));
    }

    public function show(ActivityLog $log): View
    {
        $log->load('user');
        return view('admin.logs.show', compact('log'));
    }

    public function analytics(Request $request): View
    {
        $days = $request->get('days', 7);
        $endDate = now();
        $startDate = now()->subDays($days);

        // Activity trends
        $activityTrends = ActivityLog::selectRaw('DATE(created_at) as date, activity_type, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date', 'activity_type')
            ->orderBy('date')
            ->get()
            ->groupBy('date');

        // User activity
        $userActivity = ActivityLog::selectRaw('user_id, COUNT(*) as activity_count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('user_id')
            ->groupBy('user_id')
            ->with('user')
            ->orderBy('activity_count', 'desc')
            ->limit(10)
            ->get();

        // Security alerts
        $securityAlerts = ActivityLog::where('severity', 'error')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('activity_type', ['login', 'download', 'payment'])
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.logs.analytics', compact('activityTrends', 'userActivity', 'securityAlerts', 'days'));
    }

    public function clear(Request $request)
    {
        $request->validate([
            'older_than_days' => 'required|integer|min:1|max:365'
        ]);

        $cutoffDate = now()->subDays($request->older_than_days);
        $deletedCount = ActivityLog::where('created_at', '<', $cutoffDate)->delete();

        ActivityLog::logActivity(
            'admin_action',
            "Cleared {$deletedCount} activity logs older than {$request->older_than_days} days",
            Auth::id(),
            ['deleted_count' => $deletedCount, 'cutoff_date' => $cutoffDate]
        );

        return redirect()->route('admin.logs.index')
            ->with('success', "Cleared {$deletedCount} old activity logs.");
    }
}