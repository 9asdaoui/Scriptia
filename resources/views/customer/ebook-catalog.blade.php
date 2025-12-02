<x-app-layout>
    <x-slot name="title">E-book Catalog</x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Search and Filters -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <form method="GET" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- Search -->
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                            <input type="text" id="search" name="search" value="{{ request('search') }}" 
                                   placeholder="Title, author, description..." 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <select id="category" name="category" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Author -->
                        <div>
                            <label for="author" class="block text-sm font-medium text-gray-700 mb-2">Author</label>
                            <input type="text" id="author" name="author" value="{{ request('author') }}" 
                                   placeholder="Author name..." 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>

                        <!-- Price Range -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price Range</label>
                            <div class="flex space-x-2">
                                <input type="number" name="price_min" value="{{ request('price_min') }}" 
                                       placeholder="Min" step="0.01" min="0"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <input type="number" name="price_max" value="{{ request('price_max') }}" 
                                       placeholder="Max" step="0.01" min="0"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                        
                        @if(request()->hasAny(['search', 'category', 'author', 'price_min', 'price_max']))
                            <a href="{{ route('ebooks.index') }}" class="text-gray-600 hover:text-gray-800">
                                <i class="fas fa-times mr-1"></i>Clear Filters
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Results Info -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">E-book Catalog</h1>
                <p class="text-gray-600">{{ $ebooks->total() }} {{ Str::plural('book', $ebooks->total()) }} found</p>
            </div>

            <!-- E-books Grid -->
            @if($ebooks->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
                    @foreach($ebooks as $ebook)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                            <!-- Cover Image -->
                            @if($ebook->cover_image)
                                <img src="{{ Storage::url($ebook->cover_image) }}" alt="{{ $ebook->title }}" 
                                     class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                                    <i class="fas fa-book text-white text-4xl"></i>
                                </div>
                            @endif

                            <!-- Book Info -->
                            <div class="p-4">
                                <div class="mb-2">
                                    <span class="inline-block bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded-full">
                                        {{ $ebook->category->name }}
                                    </span>
                                </div>
                                
                                <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2">{{ $ebook->title }}</h3>
                                <p class="text-sm text-gray-600 mb-2">by {{ $ebook->author }}</p>
                                <p class="text-gray-700 text-sm mb-3 line-clamp-2">{{ $ebook->description }}</p>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-2xl font-bold text-indigo-600">${{ $ebook->price }}</span>
                                    <div class="flex space-x-2">
                                        <a href="{{ route('ebooks.show', $ebook->slug) }}" 
                                           class="text-indigo-600 hover:text-indigo-700 font-medium text-sm">
                                            Details
                                        </a>
                                        <button onclick="addToCart({{ $ebook->id }})" 
                                                class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700 transition">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $ebooks->appends(request()->query())->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <i class="fas fa-book text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No e-books found</h3>
                    <p class="text-gray-600 mb-4">Try adjusting your search criteria or browse all categories.</p>
                    <a href="{{ route('ebooks.index') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition">
                        Browse All E-books
                    </a>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function addToCart(ebookId) {
            fetch(`/cart/add/${ebookId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update cart count
                    const cartCount = document.getElementById('cart-count');
                    if (cartCount) {
                        cartCount.textContent = data.cartCount;
                    }
                    
                    // Show success message
                    alert('E-book added to cart!');
                } else {
                    alert('Error adding e-book to cart');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding e-book to cart');
            });
        }
    </script>
    @endpush
</x-app-layout>