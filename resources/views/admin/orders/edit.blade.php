@extends('layouts.admin')

@section('title', 'Edit Order')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Order #{{ $order->order_number }}</h1>
            <p class="mt-2 text-sm text-gray-700">Update order status, payment information, and other details</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('admin.orders.show', $order) }}" 
               class="inline-flex items-center rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Order
            </a>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="bg-white shadow rounded-lg">
        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-6 p-6">
            @csrf
            @method('PUT')

            <!-- Payment Status -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="payment_status" class="block text-sm font-medium text-gray-700">Payment Status</label>
                    <select name="payment_status" id="payment_status" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('payment_status') border-red-300 @enderror">
                        <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ $order->payment_status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="cancelled" {{ $order->payment_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                    @error('payment_status')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-sm text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        Changing to 'completed' will automatically generate download links for the customer.
                    </p>
                </div>

                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700">Payment Method</label>
                    <select name="payment_method" id="payment_method" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('payment_method') border-red-300 @enderror">
                        <option value="">Select Payment Method</option>
                        <option value="stripe" {{ $order->payment_method === 'stripe' ? 'selected' : '' }}>
                            <i class="fab fa-cc-stripe"></i> Stripe (Credit Card)
                        </option>
                        <option value="paypal" {{ $order->payment_method === 'paypal' ? 'selected' : '' }}>
                            <i class="fab fa-paypal"></i> PayPal
                        </option>
                        <option value="bank_transfer" {{ $order->payment_method === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="cash" {{ $order->payment_method === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="other" {{ $order->payment_method === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('payment_method')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Payment IDs -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="stripe_payment_intent_id" class="block text-sm font-medium text-gray-700">
                        Stripe Payment Intent ID
                        <span class="text-gray-500">(Optional)</span>
                    </label>
                    <input type="text" name="stripe_payment_intent_id" id="stripe_payment_intent_id" 
                           value="{{ old('stripe_payment_intent_id', $order->stripe_payment_intent_id) }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('stripe_payment_intent_id') border-red-300 @enderror"
                           placeholder="pi_1234567890">
                    @error('stripe_payment_intent_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">For Stripe payments, enter the payment intent ID</p>
                </div>

                <div>
                    <label for="paypal_order_id" class="block text-sm font-medium text-gray-700">
                        PayPal Order ID
                        <span class="text-gray-500">(Optional)</span>
                    </label>
                    <input type="text" name="paypal_order_id" id="paypal_order_id" 
                           value="{{ old('paypal_order_id', $order->paypal_order_id) }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('paypal_order_id') border-red-300 @enderror"
                           placeholder="PAYPAL123456789">
                    @error('paypal_order_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">For PayPal payments, enter the order ID</p>
                </div>
            </div>

            <!-- Order Amount -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="total_amount" class="block text-sm font-medium text-gray-700">Total Amount</label>
                    <div class="relative mt-1 rounded-md shadow-sm">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <span class="text-gray-500 sm:text-sm">$</span>
                        </div>
                        <input type="number" name="total_amount" id="total_amount" step="0.01" min="0"
                               value="{{ old('total_amount', $order->total_amount) }}"
                               class="block w-full rounded-md border-gray-300 pl-7 pr-12 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('total_amount') border-red-300 @enderror"
                               placeholder="0.00">
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                            <span class="text-gray-500 sm:text-sm">USD</span>
                        </div>
                    </div>
                    @error('total_amount')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">Current calculated total: ${{ number_format($order->orderItems->sum(function($item) { return $item->price * $item->quantity; }), 2) }}</p>
                </div>

                <div>
                    <label for="order_number" class="block text-sm font-medium text-gray-700">Order Number</label>
                    <input type="text" name="order_number" id="order_number" 
                           value="{{ old('order_number', $order->order_number) }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('order_number') border-red-300 @enderror"
                           placeholder="ORD-123456">
                    @error('order_number')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">Unique identifier for this order</p>
                </div>
            </div>

            <!-- Billing Information -->
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Billing Information</h3>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="billing_name" class="block text-sm font-medium text-gray-700">Billing Name</label>
                        <input type="text" name="billing_name" id="billing_name" 
                               value="{{ old('billing_name', $order->billing_name) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('billing_name') border-red-300 @enderror">
                        @error('billing_name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="billing_email" class="block text-sm font-medium text-gray-700">Billing Email</label>
                        <input type="email" name="billing_email" id="billing_email" 
                               value="{{ old('billing_email', $order->billing_email) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('billing_email') border-red-300 @enderror">
                        @error('billing_email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <button type="button" onclick="window.history.back()" 
                        class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" 
                        class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    <i class="fas fa-save mr-2"></i>
                    Update Order
                </button>
            </div>
        </form>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            @if($order->payment_status !== 'completed')
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" 
                            class="w-full inline-flex justify-center items-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500"
                            onclick="return confirm('Mark this order as completed? This will generate download links for the customer.')">
                        <i class="fas fa-check mr-2"></i>
                        Mark as Completed
                    </button>
                </form>
            @endif

            @if($order->payment_status === 'completed')
                <form action="{{ route('admin.orders.generate-downloads', $order) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            class="w-full inline-flex justify-center items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500"
                            onclick="return confirm('Regenerate download links for this order?')">
                        <i class="fas fa-download mr-2"></i>
                        Regenerate Downloads
                    </button>
                </form>
            @endif

            @if(!in_array($order->payment_status, ['cancelled', 'refunded']))
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" 
                            class="w-full inline-flex justify-center items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500"
                            onclick="return confirm('Cancel this order? This action cannot be undone.')">
                        <i class="fas fa-ban mr-2"></i>
                        Cancel Order
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Order Items (Read-only) -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Order Items</h3>
            <p class="mt-1 text-sm text-gray-600">These items cannot be edited from this page. Create a new order to modify items.</p>
        </div>
        <div class="overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($order->orderItems as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($item->ebook->cover_image)
                                        <img class="h-12 w-8 rounded object-cover" src="{{ Storage::url($item->ebook->cover_image) }}" alt="{{ $item->ebook->title }}">
                                    @else
                                        <div class="h-12 w-8 bg-gray-200 rounded flex items-center justify-center">
                                            <i class="fas fa-book text-gray-400 text-xs"></i>
                                        </div>
                                    @endif
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->ebook->title }}</div>
                                        <div class="text-sm text-gray-500">by {{ $item->ebook->author }}</div>
                                    </div>
                                </div>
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
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-900">Total:</td>
                        <td class="px-6 py-3 whitespace-nowrap text-sm font-bold text-gray-900">
                            ${{ number_format($order->orderItems->sum(function($item) { return $item->price * $item->quantity; }), 2) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show/hide payment ID fields based on selected payment method
    const paymentMethodSelect = document.getElementById('payment_method');
    const stripeField = document.getElementById('stripe_payment_intent_id').closest('.grid').children[0];
    const paypalField = document.getElementById('paypal_order_id').closest('.grid').children[1];
    
    function togglePaymentFields() {
        const method = paymentMethodSelect.value;
        
        // Reset visibility
        stripeField.style.opacity = '0.5';
        paypalField.style.opacity = '0.5';
        
        // Highlight relevant field
        if (method === 'stripe') {
            stripeField.style.opacity = '1';
        } else if (method === 'paypal') {
            paypalField.style.opacity = '1';
        }
    }
    
    paymentMethodSelect.addEventListener('change', togglePaymentFields);
    togglePaymentFields(); // Initialize on page load
});
</script>
@endsection