@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Order #{{ $order->order_number }}</h1>
            <p class="mt-2 text-sm text-gray-700">Order placed on {{ $order->created_at->format('M d, Y \a\t g:i A') }}</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none space-x-3">
            <a href="{{ route('admin.orders.edit', $order) }}" 
               class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                <i class="fas fa-edit mr-2"></i>
                Edit Order
            </a>
            <a href="{{ route('admin.orders.index') }}" 
               class="inline-flex items-center rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Orders
            </a>
        </div>
    </div>

    <!-- Order Status Card -->
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Order Status</h2>
                <div class="mt-2 flex items-center space-x-4">
                    @switch($order->payment_status)
                        @case('completed')
                            <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800">
                                <i class="fas fa-check-circle mr-2"></i>
                                Payment Completed
                            </span>
                            @break
                        @case('pending')
                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-800">
                                <i class="fas fa-clock mr-2"></i>
                                Payment Pending
                            </span>
                            @break
                        @case('failed')
                            <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-sm font-medium text-red-800">
                                <i class="fas fa-times-circle mr-2"></i>
                                Payment Failed
                            </span>
                            @break
                        @case('cancelled')
                            <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-800">
                                <i class="fas fa-ban mr-2"></i>
                                Order Cancelled
                            </span>
                            @break
                        @case('refunded')
                            <span class="inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-sm font-medium text-purple-800">
                                <i class="fas fa-undo mr-2"></i>
                                Payment Refunded
                            </span>
                            @break
                        @default
                            <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-800">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                    @endswitch

                    @if($order->payment_method)
                        <span class="text-sm text-gray-500">
                            via 
                            @if($order->payment_method === 'stripe')
                                <i class="fab fa-cc-stripe text-blue-600"></i> Credit Card
                            @elseif($order->payment_method === 'paypal')
                                <i class="fab fa-paypal text-blue-500"></i> PayPal
                            @else
                                {{ ucfirst($order->payment_method) }}
                            @endif
                        </span>
                    @endif
                </div>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-gray-900">${{ number_format($order->total_amount, 2) }}</div>
                <div class="text-sm text-gray-500">Total Amount</div>
            </div>
        </div>
    </div>

    <!-- Order Details Grid -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Customer Information -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Customer Information</h3>
            <div class="space-y-3">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $order->user->name ?? $order->billing_name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $order->user->email ?? $order->billing_email }}</dd>
                </div>
                @if($order->user)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Customer Since</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $order->user->created_at->format('M d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Total Orders</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $order->user->orders()->count() }}</dd>
                    </div>
                    <div class="pt-3">
                        <a href="{{ route('admin.users.show', $order->user) }}" class="text-indigo-600 hover:text-indigo-500 text-sm font-medium">
                            <i class="fas fa-user mr-1"></i>
                            View Customer Profile
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Payment Information -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Payment Information</h3>
            <div class="space-y-3">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Order Number</dt>
                    <dd class="mt-1 text-sm font-gray-900 font-mono">#{{ $order->order_number }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Payment Method</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        @if($order->payment_method === 'stripe')
                            <i class="fab fa-cc-stripe text-blue-600 mr-1"></i> Credit Card (Stripe)
                        @elseif($order->payment_method === 'paypal')
                            <i class="fab fa-paypal text-blue-500 mr-1"></i> PayPal
                        @else
                            {{ ucfirst($order->payment_method ?? 'N/A') }}
                        @endif
                    </dd>
                </div>
                @if($order->stripe_payment_intent_id)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Stripe Payment Intent</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $order->stripe_payment_intent_id }}</dd>
                    </div>
                @endif
                @if($order->paypal_order_id)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">PayPal Order ID</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $order->paypal_order_id }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="text-sm font-medium text-gray-500">Order Date</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $order->created_at->format('M d, Y \a\t g:i A') }}</dd>
                </div>
                @if($order->updated_at->ne($order->created_at))
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $order->updated_at->format('M d, Y \a\t g:i A') }}</dd>
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Statistics -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Order Statistics</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <dt class="text-sm font-medium text-gray-500">Total Items</dt>
                    <dd class="text-sm text-gray-900">{{ $totalItems }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm font-medium text-gray-500">Unique Books</dt>
                    <dd class="text-sm text-gray-900">{{ $totalBooks }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm font-medium text-gray-500">Subtotal</dt>
                    <dd class="text-sm text-gray-900">${{ number_format($order->total_amount, 2) }}</dd>
                </div>
                <div class="flex justify-between border-t border-gray-200 pt-3">
                    <dt class="text-sm font-semibold text-gray-900">Total</dt>
                    <dd class="text-sm font-semibold text-gray-900">${{ number_format($order->total_amount, 2) }}</dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Order Items</h3>
        </div>
        <div class="overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($order->orderItems as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($item->ebook->cover_image)
                                        <img class="h-16 w-12 rounded object-cover" src="{{ Storage::url($item->ebook->cover_image) }}" alt="{{ $item->ebook->title }}">
                                    @else
                                        <div class="h-16 w-12 bg-gray-200 rounded flex items-center justify-center">
                                            <i class="fas fa-book text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            <a href="{{ route('admin.ebooks.show', $item->ebook) }}" class="hover:text-indigo-600">
                                                {{ $item->ebook->title }}
                                            </a>
                                        </div>
                                        <div class="text-sm text-gray-500">by {{ $item->ebook->author }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($item->ebook->category)
                                    <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                        {{ $item->ebook->category->name }}
                                    </span>
                                @else
                                    <span class="text-gray-400">No Category</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                ${{ number_format($item->price, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $item->quantity }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                ${{ number_format($item->price * $item->quantity, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="{{ route('admin.ebooks.show', $item->ebook) }}" class="text-indigo-600 hover:text-indigo-900">
                                    View Book
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Related Orders -->
    @if($userOrders->count() > 0)
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Other Orders from This Customer</h3>
            </div>
            <div class="overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($userOrders as $relatedOrder)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <a href="{{ route('admin.orders.show', $relatedOrder) }}" class="hover:text-indigo-600">
                                        #{{ $relatedOrder->order_number }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @switch($relatedOrder->payment_status)
                                        @case('completed')
                                            <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                                Completed
                                            </span>
                                            @break
                                        @case('pending')
                                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">
                                                Pending
                                            </span>
                                            @break
                                        @default
                                            <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800">
                                                {{ ucfirst($relatedOrder->payment_status) }}
                                            </span>
                                    @endswitch
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    ${{ number_format($relatedOrder->total_amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $relatedOrder->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('admin.orders.show', $relatedOrder) }}" class="text-indigo-600 hover:text-indigo-900">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection