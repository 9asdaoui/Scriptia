<x-app-layout>
    <x-slot name="title">Shopping Cart</x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

            @if(empty($cartItems))
                <!-- Empty Cart -->
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <i class="fas fa-shopping-cart text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Your cart is empty</h3>
                    <p class="text-gray-600 mb-6">Looks like you haven't added anything to your cart yet.</p>
                    <a href="{{ route('ebooks.index') }}" 
                       class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                        Browse E-books
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <div class="p-6 border-b border-gray-200">
                                <h2 class="text-lg font-semibold text-gray-900">Cart Items</h2>
                            </div>
                            
                            <div class="divide-y divide-gray-200">
                                @foreach($cartItems as $item)
                                    <div class="p-6 flex items-center space-x-4">
                                        <!-- Book Cover -->
                                        <div class="flex-shrink-0">
                                            @if($item['ebook']->cover_image)
                                                <img src="{{ Storage::url($item['ebook']->cover_image) }}" 
                                                     alt="{{ $item['ebook']->title }}" 
                                                     class="w-20 h-28 object-cover rounded">
                                            @else
                                                <div class="w-20 h-28 bg-gradient-to-br from-indigo-500 to-purple-600 rounded flex items-center justify-center">
                                                    <i class="fas fa-book text-white text-lg"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Book Details -->
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-lg font-semibold text-gray-900 truncate">
                                                <a href="{{ route('ebooks.show', $item['ebook']->slug) }}" 
                                                   class="hover:text-indigo-600 transition">
                                                    {{ $item['ebook']->title }}
                                                </a>
                                            </h3>
                                            <p class="text-sm text-gray-600 mb-2">by {{ $item['ebook']->author }}</p>
                                            <p class="text-sm text-gray-500">{{ $item['ebook']->category->name }}</p>
                                        </div>

                                        <!-- Quantity and Price -->
                                        <div class="flex items-center space-x-4">
                                            <!-- Quantity -->
                                            <div class="flex items-center">
                                                <form action="{{ route('cart.update', $item['ebook']) }}" method="POST" class="flex items-center">
                                                    @csrf
                                                    @method('PATCH')
                                                    <label for="quantity_{{ $item['ebook']->id }}" class="sr-only">Quantity</label>
                                                    <input type="number" 
                                                           id="quantity_{{ $item['ebook']->id }}" 
                                                           name="quantity" 
                                                           value="{{ $item['quantity'] }}" 
                                                           min="1" 
                                                           max="10"
                                                           class="w-16 border border-gray-300 rounded px-2 py-1 text-center focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                                           onchange="this.form.submit()">
                                                </form>
                                            </div>

                                            <!-- Price -->
                                            <div class="text-right">
                                                <p class="text-sm text-gray-600">Unit Price</p>
                                                <p class="font-semibold text-gray-900">${{ $item['ebook']->price }}</p>
                                            </div>

                                            <!-- Subtotal -->
                                            <div class="text-right">
                                                <p class="text-sm text-gray-600">Subtotal</p>
                                                <p class="font-semibold text-indigo-600">${{ number_format($item['subtotal'], 2) }}</p>
                                            </div>

                                            <!-- Remove Button -->
                                            <form action="{{ route('cart.remove', $item['ebook']) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="text-red-600 hover:text-red-700 transition"
                                                        onclick="return confirm('Remove this item from cart?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Continue Shopping -->
                        <div class="mt-6">
                            <a href="{{ route('ebooks.index') }}" 
                               class="text-indigo-600 hover:text-indigo-700 font-medium">
                                <i class="fas fa-arrow-left mr-2"></i>Continue Shopping
                            </a>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h2>
                            
                            <div class="space-y-4">
                                <!-- Items Summary -->
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Items ({{ count($cartItems) }})</span>
                                    <span class="text-gray-900">${{ number_format($total, 2) }}</span>
                                </div>

                                <!-- Shipping -->
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Shipping</span>
                                    <span class="text-green-600 font-medium">FREE</span>
                                </div>

                                <!-- Divider -->
                                <div class="border-t border-gray-200"></div>

                                <!-- Total -->
                                <div class="flex justify-between text-lg font-semibold">
                                    <span class="text-gray-900">Total</span>
                                    <span class="text-indigo-600">${{ number_format($total, 2) }}</span>
                                </div>

                                <!-- Checkout Button -->
                                @auth
                                    <a href="{{ route('checkout.index') }}" 
                                       class="w-full bg-indigo-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-indigo-700 transition block">
                                        Proceed to Checkout
                                    </a>
                                @else
                                    <div class="space-y-2">
                                        <a href="{{ route('login') }}" 
                                           class="w-full bg-indigo-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-indigo-700 transition block">
                                            Sign In to Checkout
                                        </a>
                                        <p class="text-xs text-gray-500 text-center">
                                            Don't have an account? 
                                            <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-700">Sign up</a>
                                        </p>
                                    </div>
                                @endauth

                                <!-- Security Notice -->
                                <div class="text-xs text-gray-500 text-center pt-4 border-t border-gray-200">
                                    <i class="fas fa-lock mr-1"></i>
                                    Secure checkout with SSL encryption
                                </div>
                            </div>
                        </div>

                        <!-- Features -->
                        <div class="mt-6 bg-gray-50 rounded-lg p-4">
                            <h3 class="font-semibold text-gray-900 mb-3">Why shop with us?</h3>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <li class="flex items-center">
                                    <i class="fas fa-download text-indigo-600 mr-2"></i>
                                    Instant download after purchase
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-shield-alt text-indigo-600 mr-2"></i>
                                    Secure payment processing
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-headset text-indigo-600 mr-2"></i>
                                    24/7 customer support
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-undo text-indigo-600 mr-2"></i>
                                    30-day money-back guarantee
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>