<x-app-layout>
    <x-slot name="title">Shopping Cart</x-slot>
    
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-black text-gradient mb-4">Your Shopping Cart</h1>
                <p class="text-xl text-slate-600 dark:text-slate-300">Review your selected e-books before checkout</p>
            </div>

            @if(session('cart') && count(session('cart')) > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2 space-y-6">
                        @foreach(session('cart') as $id => $details)
                            <div class="card-enhanced p-6 hover:shadow-2xl transition-all duration-300" x-data="{ quantity: {{ $details['quantity'] }} }">
                                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-4 sm:space-y-0 sm:space-x-6">
                                    <!-- Book Cover -->
                                    <div class="flex-shrink-0">
                                        @if($details['cover_image'])
                                            <img src="{{ Storage::url($details['cover_image']) }}" alt="{{ $details['title'] }}" class="w-24 h-32 object-cover rounded-xl shadow-lg">
                                        @else
                                            <div class="w-24 h-32 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                                <i class="fas fa-book text-white text-2xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Book Details -->
                                    <div class="flex-1 space-y-3">
                                        <div>
                                            <h3 class="text-xl font-bold text-slate-900 dark:text-white line-clamp-2">{{ $details['title'] }}</h3>
                                            <p class="text-slate-600 dark:text-slate-400 font-medium">by {{ $details['author'] }}</p>
                                        </div>
                                        
                                        <p class="text-slate-700 dark:text-slate-300 text-sm line-clamp-2">{{ $details['description'] ?? 'Premium e-book with instant download.' }}</p>
                                        
                                        <!-- Price & Quantity -->
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-4">
                                                <span class="text-2xl font-black text-gradient">${{ number_format($details['price'], 2) }}</span>
                                                @if($details['price'] > 20)
                                                    <span class="px-2 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 text-xs font-semibold rounded-full">
                                                        Premium
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            <!-- Quantity Controls -->
                                            <div class="flex items-center space-x-3">
                                                <div class="flex items-center bg-slate-100 dark:bg-slate-700 rounded-xl">
                                                    <button @click="quantity > 1 ? (quantity--, updateQuantity({{ $id }}, quantity)) : removeFromCart({{ $id }})" class="p-2 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-l-xl transition-colors">
                                                        <i class="fas fa-minus text-slate-600 dark:text-slate-300 text-sm"></i>
                                                    </button>
                                                    <span x-text="quantity" class="px-4 py-2 font-semibold text-slate-900 dark:text-white min-w-[3rem] text-center"></span>
                                                    <button @click="quantity++, updateQuantity({{ $id }}, quantity)" class="p-2 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-r-xl transition-colors">
                                                        <i class="fas fa-plus text-slate-600 dark:text-slate-300 text-sm"></i>
                                                    </button>
                                                </div>
                                                
                                                <button onclick="removeFromCart({{ $id }})" class="p-2 text-red-600 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition-all duration-200">
                                                    <i class="fas fa-trash text-sm"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="card-enhanced p-8 sticky top-8">
                            <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-6">Order Summary</h3>
                            
                            <div class="space-y-4 mb-6">
                                @php
                                    $subtotal = 0;
                                    $itemCount = 0;
                                @endphp
                                
                                @foreach(session('cart') as $details)
                                    @php
                                        $subtotal += $details['price'] * $details['quantity'];
                                        $itemCount += $details['quantity'];
                                    @endphp
                                    <div class="flex justify-between text-sm">
                                        <span class="text-slate-600 dark:text-slate-400">{{ Str::limit($details['title'], 25) }} (×{{ $details['quantity'] }})</span>
                                        <span class="font-semibold text-slate-900 dark:text-white">${{ number_format($details['price'] * $details['quantity'], 2) }}</span>
                                    </div>
                                @endforeach
                                
                                <hr class="border-slate-200 dark:border-slate-700">
                                
                                <div class="flex justify-between">
                                    <span class="text-slate-600 dark:text-slate-400">Subtotal ({{ $itemCount }} {{ Str::plural('item', $itemCount) }})</span>
                                    <span class="font-semibold text-slate-900 dark:text-white">${{ number_format($subtotal, 2) }}</span>
                                </div>
                                
                                <div class="flex justify-between">
                                    <span class="text-slate-600 dark:text-slate-400">Processing Fee</span>
                                    <span class="font-semibold text-emerald-600 dark:text-emerald-400">FREE</span>
                                </div>
                                
                                <div class="flex justify-between">
                                    <span class="text-slate-600 dark:text-slate-400">Instant Download</span>
                                    <span class="font-semibold text-emerald-600 dark:text-emerald-400">Included</span>
                                </div>
                                
                                <hr class="border-slate-300 dark:border-slate-600">
                                
                                <div class="flex justify-between text-lg">
                                    <span class="font-bold text-slate-900 dark:text-white">Total</span>
                                    <span class="font-black text-2xl text-gradient">${{ number_format($subtotal, 2) }}</span>
                                </div>
                            </div>
                            
                            <!-- Checkout Buttons -->
                            <div class="space-y-3">
                                @auth
                                    <a href="{{ route('checkout.index') }}" class="btn-primary w-full text-center py-4 text-lg font-bold">
                                        <i class="fas fa-credit-card mr-2"></i>Proceed to Checkout
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn-primary w-full text-center py-4 text-lg font-bold">
                                        <i class="fas fa-sign-in-alt mr-2"></i>Login to Checkout
                                    </a>
                                @endauth
                                
                                <a href="{{ route('ebooks.index') }}" class="btn-secondary w-full text-center py-3">
                                    <i class="fas fa-arrow-left mr-2"></i>Continue Shopping
                                </a>
                            </div>
                            
                            <!-- Trust Badges -->
                            <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-700">
                                <div class="text-center space-y-3">
                                    <div class="flex items-center justify-center space-x-4 text-slate-500 dark:text-slate-400">
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-shield-alt text-green-500"></i>
                                            <span class="text-xs font-medium">Secure</span>
                                        </div>
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-download text-blue-500"></i>
                                            <span class="text-xs font-medium">Instant</span>
                                        </div>
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-undo text-purple-500"></i>
                                            <span class="text-xs font-medium">Refundable</span>
                                        </div>
                                    </div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        256-bit SSL encryption • Instant download • 30-day money back guarantee
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart -->
                <div class="text-center py-16">
                    <div class="w-32 h-32 bg-gradient-to-br from-slate-200 to-slate-300 dark:from-slate-700 dark:to-slate-600 rounded-full flex items-center justify-center mx-auto mb-8">
                        <i class="fas fa-shopping-cart text-4xl text-slate-400 dark:text-slate-500"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Your cart is empty</h3>
                    <p class="text-xl text-slate-600 dark:text-slate-400 mb-8 max-w-md mx-auto">
                        Discover amazing e-books and add them to your cart to get started.
                    </p>
                    <a href="{{ route('ebooks.index') }}" class="btn-primary text-lg">
                        <i class="fas fa-book-open mr-2"></i>Browse E-books
                    </a>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function updateQuantity(id, quantity) {
            fetch(`/cart/${id}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ quantity: quantity })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartCount(data.cartCount);
                    showNotification('Quantity updated!', 'success');
                    // Reload page to update totals
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showNotification('Error updating quantity', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error updating quantity', 'error');
            });
        }

        function removeFromCart(id) {
            if (confirm('Remove this item from your cart?')) {
                fetch(`/cart/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateCartCount(data.cartCount);
                        showNotification('Item removed from cart', 'success');
                        location.reload();
                    } else {
                        showNotification('Error removing item from cart', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error removing item from cart', 'error');
                });
            }
        }

        function updateCartCount(count) {
            document.getElementById('cart-count').textContent = count;
            const mobileCount = document.getElementById('cart-count-mobile');
            if (mobileCount) mobileCount.textContent = count;
        }
        
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-xl shadow-lg transition-all duration-300 transform translate-x-full ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
            notification.innerHTML = `
                <div class="flex items-center space-x-2">
                    <i class="fas ${type === 'success' ? 'fa-check' : 'fa-times'}-circle"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    </script>
    @endpush
</x-app-layout>