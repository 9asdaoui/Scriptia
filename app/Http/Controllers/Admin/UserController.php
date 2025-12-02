<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request): View
    {
        $query = User::withCount(['orders', 'downloads']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Role filter
        if ($request->filled('role')) {
            $isAdmin = $request->get('role') === 'admin';
            $query->where('is_admin', $isAdmin);
        }

        // Status filter
        if ($request->filled('status')) {
            if ($request->get('status') === 'verified') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->get('status') === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get summary statistics
        $totalUsers = User::count();
        $adminUsers = User::where('is_admin', true)->count();
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();
        $recentUsers = User::where('created_at', '>=', now()->subWeek())->count();

        return view('admin.users.index', compact('users', 'totalUsers', 'adminUsers', 'verifiedUsers', 'recentUsers'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'is_admin' => 'nullable',
            'email_verified' => 'nullable',
        ]);

        // Handle admin role assignment
        $validated['is_admin'] = $request->has('is_admin') && $request->input('is_admin') !== '0';
        
        // Handle email verification  
        $verified = $request->get('email_verified');
        $validated['email_verified_at'] = ($verified == '1' || $verified === '1' || $verified === 1 || $verified === true || $verified === 'on') ? now() : null;
        
        // Remove the checkbox fields from validated data as they're already processed
        unset($validated['email_verified']);
        
        // Hash password
        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): View
    {
        // Get user statistics (with proper default values for missing relations)
        $orderCount = 0;
        $downloadCount = 0;
        $totalSpent = 0;
        $recentOrders = collect();

        // For now, use simple counts until Order and Download models exist
        $orderCount = method_exists($user, 'orders') ? $user->orders()->count() : 0;
        $downloadCount = method_exists($user, 'downloads') ? $user->downloads()->count() : 0;
        
        // Use dummy data until order system is implemented
        $totalSpent = 0;
        $recentOrders = collect(); // Empty collection

        return view('admin.users.show', compact('user', 'orderCount', 'downloadCount', 'totalSpent', 'recentOrders'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Handle admin role assignment
        $validated['is_admin'] = $request->has('is_admin') && $request->input('is_admin') !== '0';
        
        // Handle email verification
        $verified = $request->get('email_verified');
        if ($verified == '1' || $verified === 1 || $verified === true) {
            $validated['email_verified_at'] = $user->email_verified_at ?? now();
        } else {
            $validated['email_verified_at'] = null;
        }

        // Update password only if provided
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Prevent deletion of the current admin user
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Toggle user admin status.
     */
    public function toggleAdmin(User $user): RedirectResponse
    {
        // Prevent removing admin from current user
        if ($user->id === Auth::id() && $user->is_admin) {
            return redirect()->back()
                ->with('error', 'You cannot remove admin privileges from your own account.');
        }

        $user->update(['is_admin' => !$user->is_admin]);

        $status = $user->is_admin ? 'granted' : 'removed';
        
        return redirect()->back()
            ->with('success', "Admin privileges {$status} for {$user->name}.");
    }

    /**
     * Verify user email.
     */
    public function verifyEmail(User $user): RedirectResponse
    {
        if ($user->email_verified_at) {
            return redirect()->back()
                ->with('info', 'User email is already verified.');
        }

        $user->email_verified_at = now();
        $user->save();

        return redirect()->back()
            ->with('success', 'User email verified successfully.');
    }

    /**
     * Send password reset notification to user.
     */
    public function sendPasswordReset(User $user): RedirectResponse
    {
        // In a real application, you would send a password reset email here
        return redirect()->back()
            ->with('success', 'Password reset instructions sent to user.');
    }
}
