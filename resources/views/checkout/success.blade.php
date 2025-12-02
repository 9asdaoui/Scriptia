<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Complete') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Success Message -->
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-check text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-2">Payment Successful!</h3>
                        <p class="text-gray-600">Your order has been confirmed and your e-books are now available.</p>
                    </div>

                    <!-- Order Details -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h4 class="font-medium text-lg mb-4">Order Details</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-600">Order Number:</span>
                                <span class="font-medium ml-2">{{ $order->order_number }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Total Amount:</span>
                                <span class="font-medium ml-2">${{ number_format($order->total_amount, 2) }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Payment Method:</span>
                                <span class="font-medium ml-2">{{ ucfirst($order->payment_method) }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Order Date:</span>
                                <span class="font-medium ml-2">{{ $order->created_at->format('M d, Y H:i') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Purchased Items -->
                    <div class="mb-6">
                        <h4 class="font-medium text-lg mb-4">Your E-books</h4>
                        <div class="space-y-3">
                            @foreach($order->items as $item)
                                <div class="flex items-center justify-between p-4 border rounded-lg">
                                    <div class="flex items-center space-x-4">
                                        <img src="{{ asset('storage/' . $item->ebook->cover_image) }}" alt="{{ $item->ebook->title }}" class="w-12 h-16 object-cover rounded">
                                        <div>
                                            <h5 class="font-medium">{{ $item->ebook->title }}</h5>
                                            <p class="text-sm text-gray-600">by {{ $item->ebook->author }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-medium">${{ number_format($item->price, 2) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Important Information -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <h4 class="font-medium text-blue-800 mb-2">Important Information</h4>
                        <ul class="text-sm text-blue-700 space-y-1">
                            <li>• A confirmation email has been sent to {{ $order->user->email }}</li>
                            <li>• Each e-book can be downloaded up to 5 times</li>
                            <li>• Download links expire 1 year from today</li>
                            <li>• All digital sales are final - no returns or refunds</li>
                        </ul>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('library.index') }}" class="flex-1 bg-indigo-600 text-white text-center py-3 px-4 rounded-md hover:bg-indigo-700 transition">
                            Access Your Library
                        </a>
                        <a href="{{ route('ebooks.index') }}" class="flex-1 border border-gray-300 text-gray-700 text-center py-3 px-4 rounded-md hover:bg-gray-50 transition">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>