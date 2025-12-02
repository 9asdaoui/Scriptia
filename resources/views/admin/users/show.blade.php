@extends('layouts.admin')

@section('title', 'User Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">User Details</h1>
            <p class="mt-2 text-sm text-gray-700">Complete user account information and activity</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Users
            </a>
        </div>
    </div>

    <!-- User Profile Card -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-8">
            <div class="flex items-center">
                <div class="h-16 w-16 bg-gray-300 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-gray-600 text-2xl"></i>
                </div>
                <div class="ml-6">
                    <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-lg text-gray-600">{{ $user->email }}</p>
                    <div class="flex items-center mt-2 space-x-3">
                        @if($user->is_admin)
                            <span class="inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-sm font-medium text-purple-800">
                                <i class="fas fa-crown mr-2"></i>
                                Administrator
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-800">
                                <i class="fas fa-user mr-2"></i>
                                Regular User
                            </span>
                        @endif
                        
                        @if($user->email_verified_at)
                            <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800">
                                <i class="fas fa-check-circle mr-2"></i>
                                Email Verified
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-800">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                Email Not Verified
                            </span>
                        @endif
                    </div>
                </div>
                <div class="ml-auto">
                    <a href="{{ route('admin.users.edit', $user) }}" 
                       class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                        <i class="fas fa-edit mr-2"></i>
                        Edit User
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Orders -->
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-8 w-8 bg-blue-100 rounded-md flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-semibold text-gray-900">{{ $orderCount }}</p>
                    <p class="text-sm font-medium text-gray-600">Total Orders</p>
                </div>
            </div>
        </div>

        <!-- Total Downloads -->
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-8 w-8 bg-green-100 rounded-md flex items-center justify-center">
                        <i class="fas fa-download text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-semibold text-gray-900">{{ $downloadCount }}</p>
                    <p class="text-sm font-medium text-gray-600">Total Downloads</p>
                </div>
            </div>
        </div>

        <!-- Total Spent -->
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-8 w-8 bg-yellow-100 rounded-md flex items-center justify-center">
                        <i class="fas fa-dollar-sign text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-semibold text-gray-900">${{ number_format($totalSpent, 2) }}</p>
                    <p class="text-sm font-medium text-gray-600">Total Spent</p>
                </div>
            </div>
        </div>

        <!-- Account Age -->
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-8 w-8 bg-purple-100 rounded-md flex items-center justify-center">
                        <i class="fas fa-calendar text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-2xl font-semibold text-gray-900">{{ $user->created_at->diffInDays(now()) }}</p>
                    <p class="text-sm font-medium text-gray-600">Days Active</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Account Information -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Basic Information -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Account Information</h3>
            </div>
            <div class="px-6 py-4 space-y-4">
                <div class="flex justify-between">
                    <span class="text-sm font-medium text-gray-500">Full Name</span>
                    <span class="text-sm text-gray-900">{{ $user->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm font-medium text-gray-500">Email</span>
                    <span class="text-sm text-gray-900">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm font-medium text-gray-500">Role</span>
                    <span class="text-sm text-gray-900">
                        @if($user->is_admin)
                            <span class="text-purple-600 font-semibold">Administrator</span>
                        @else
                            Regular User
                        @endif
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm font-medium text-gray-500">Email Status</span>
                    <span class="text-sm text-gray-900">
                        @if($user->email_verified_at)
                            <span class="text-green-600 font-semibold">
                                Verified on {{ $user->email_verified_at->format('M d, Y') }}
                            </span>
                        @else
                            <span class="text-yellow-600 font-semibold">Not Verified</span>
                        @endif
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm font-medium text-gray-500">Member Since</span>
                    <span class="text-sm text-gray-900">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm font-medium text-gray-500">Last Updated</span>
                    <span class="text-sm text-gray-900">{{ $user->updated_at->format('M d, Y \a\t g:i A') }}</span>
                </div>
            </div>
        </div>

        <!-- Activity Summary -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Activity Summary</h3>
            </div>
            <div class="px-6 py-4 space-y-4">
                <div class="flex justify-between">
                    <span class="text-sm font-medium text-gray-500">Total Orders</span>
                    <span class="text-sm text-gray-900">{{ $orderCount }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm font-medium text-gray-500">Total Downloads</span>
                    <span class="text-sm text-gray-900">{{ $downloadCount }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm font-medium text-gray-500">Total Spent</span>
                    <span class="text-sm text-gray-900">${{ number_format($totalSpent, 2) }}</span>
                </div>
                @if($orderCount > 0)
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-500">Average Order Value</span>
                        <span class="text-sm text-gray-900">${{ number_format($totalSpent / $orderCount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-sm font-medium text-gray-500">Account Age</span>
                    <span class="text-sm text-gray-900">{{ $user->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    @if($recentOrders->isNotEmpty())
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Recent Orders</h3>
            </div>
            <div class="overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($recentOrders as $order)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #{{ $order->id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    ${{ number_format($order->total, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $order->created_at->format('M d, Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Actions -->
    @if(auth()->id() !== $user->id)
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Account Actions</h3>
            <div class="flex flex-wrap gap-3">
                @if(!$user->email_verified_at)
                    <form method="POST" action="{{ route('admin.users.verify-email', $user) }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
                            <i class="fas fa-check-circle mr-2"></i>
                            Verify Email
                        </button>
                    </form>
                @endif
                
                @if(!$user->is_admin)
                    <form method="POST" action="{{ route('admin.users.toggle-admin', $user) }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center rounded-md bg-purple-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-500"
                                onclick="return confirm('Are you sure you want to make this user an administrator?')">
                            <i class="fas fa-crown mr-2"></i>
                            Make Admin
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.users.toggle-admin', $user) }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange-500"
                                onclick="return confirm('Are you sure you want to remove admin privileges from this user?')">
                            <i class="fas fa-user-minus mr-2"></i>
                            Remove Admin
                        </button>
                    </form>
                @endif
                
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500"
                            onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                        <i class="fas fa-trash mr-2"></i>
                        Delete User
                    </button>
                </form>
            </div>
        </div>
    @else
        <div class="bg-yellow-50 rounded-lg p-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Your Account</h3>
                    <p class="mt-2 text-sm text-yellow-700">
                        This is your own account. You cannot perform administrative actions on yourself from this interface.
                    </p>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection