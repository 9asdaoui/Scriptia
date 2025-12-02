<x-app-layout>
    <x-slot name="title">Discover Amazing E-books</x-slot>
    
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 py-24 overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="floating-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
            </div>
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 data-aos="fade-up" data-aos-duration="1000" class="text-4xl md:text-6xl font-black text-white mb-6 drop-shadow-2xl">
                Discover Your Next
                <span class="block bg-gradient-to-r from-yellow-400 to-pink-500 bg-clip-text text-transparent animate-pulse">Great Read</span>
            </h1>
            <p data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000" class="text-xl text-white/90 mb-8 max-w-3xl mx-auto drop-shadow-lg">
                Explore our vast collection of premium e-books across all genres. From bestsellers to hidden gems, find your perfect digital companion.
            </p>
        </div>
    </div>

    <!-- Search & Filter Section -->
    <div class="py-12 bg-white/90 backdrop-blur-xl border-b border-slate-200"  data-aos="fade-up" data-aos-delay="300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('ebooks.index') }}" method="GET" class="space-y-6">
                <!-- Search Bar -->
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fas fa-search text-slate-400"></i>
                        </div>
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ request('search') }}" 
                            placeholder="Search by title, author, or description..." 
                            class="input-enhanced pl-12 pr-4 w-full text-lg py-4 rounded-2xl"
                        >
                    </div>
                    <button type="submit" class="btn-primary px-8 py-4 text-lg rounded-2xl">
                        <i class="fas fa-search mr-2"></i>Search Books
                    </button>
                </div>

                <!-- Filters -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Category Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Category</label>
                        <select name="category" class="input-enhanced w-full rounded-xl">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ $category->ebooks_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Max Price</label>
                        <select name="max_price" class="input-enhanced w-full rounded-xl">
                            <option value="">Any Price</option>
                            <option value="10" {{ request('max_price') == '10' ? 'selected' : '' }}>Under $10</option>
                            <option value="25" {{ request('max_price') == '25' ? 'selected' : '' }}>Under $25</option>
                            <option value="50" {{ request('max_price') == '50' ? 'selected' : '' }}>Under $50</option>
                        </select>
                    </div>

                    <!-- Sort By -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Sort By</label>
                        <select name="sort" class="input-enhanced w-full rounded-xl">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Title A-Z</option>
                        </select>
                    </div>

                    <!-- Clear Filters -->
                    <div class="flex items-end">
                        <a href="{{ route('ebooks.index') }}" class="btn-secondary w-full text-center rounded-xl py-3">
                            <i class="fas fa-undo mr-2"></i>Clear Filters
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Section -->
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Results Header -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">
                        @if(request('search'))
                            Search Results for "{{ request('search') }}"
                        @else
                            All E-books
                        @endif
                    </h2>
                    <p class="text-slate-600 dark:text-slate-400">
                        Found {{ $ebooks->total() }} {{ Str::plural('book', $ebooks->total()) }}
                        @if($ebooks->currentPage() > 1)
                            (Page {{ $ebooks->currentPage() }} of {{ $ebooks->lastPage() }})
                        @endif
                    </p>
                </div>
                
                <!-- View Toggle -->
                <div x-data="{ view: 'grid' }" class="flex bg-slate-100 dark:bg-slate-700 rounded-xl p-1">
                    <button @click="view = 'grid'" :class="view === 'grid' ? 'bg-white dark:bg-slate-600 shadow-sm' : ''" class="px-4 py-2 rounded-lg transition-all duration-200">
                        <i class="fas fa-th-large"></i>
                    </button>
                    <button @click="view = 'list'" :class="view === 'list' ? 'bg-white dark:bg-slate-600 shadow-sm' : ''" class="px-4 py-2 rounded-lg transition-all duration-200">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>

            @if($ebooks->count() > 0)
                <!-- E-books Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" x-data="{ inView: false }" x-intersect="inView = true">
                    @foreach($ebooks as $index => $ebook)
                        <div x-show="inView" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 transform translate-y-12 scale-95" x-transition:enter-end="opacity-100 transform translate-y-0 scale-100" style="transition-delay: {{ $index % 8 * 100 }}ms" class="card-enhanced group overflow-hidden">
                            <!-- Book Cover -->
                            <div class="relative h-80 overflow-hidden">
                                @if($ebook->cover_image)
                                    <img src="{{ Storage::url($ebook->cover_image) }}" alt="{{ $ebook->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center">
                                        <i class="fas fa-book text-white text-6xl opacity-80"></i>
                                    </div>
                                @endif
                                
                                <!-- Category Badge -->
                                @if($ebook->category)
                                    <div class="absolute top-4 left-4">
                                        <span class="px-3 py-1 bg-white/90 dark:bg-slate-800/90 text-indigo-600 dark:text-indigo-400 text-xs font-bold rounded-full backdrop-blur-sm shadow-lg">
                                            {{ $ebook->category->name }}
                                        </span>
                                    </div>
                                @endif
                                
                                <!-- Price Badge -->
                                <div class="absolute top-4 right-4">
                                    <div class="px-3 py-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-full shadow-lg">
                                        ${{ number_format($ebook->price, 2) }}
                                    </div>
                                </div>
                                
                                <!-- Quick Actions -->
                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center space-x-3">
                                    <a href="{{ route('ebooks.show', $ebook->slug) }}" class="px-4 py-2 bg-white/90 text-slate-800 rounded-xl font-semibold hover:bg-white transform hover:scale-105 transition-all duration-200">
                                        <i class="fas fa-eye mr-2"></i>Preview
                                    </a>
                                    <button onclick="addToCart({{ $ebook->id }})" class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-semibold hover:from-indigo-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 shadow-lg">
                                        <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Book Details -->
                            <div class="p-6 space-y-4">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2 line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                        {{ $ebook->title }}
                                    </h3>
                                    <p class="text-slate-600 dark:text-slate-400 font-medium text-sm">by {{ $ebook->author }}</p>
                                </div>
                                
                                <p class="text-slate-700 dark:text-slate-300 text-sm line-clamp-3 leading-relaxed">
                                    {{ $ebook->description }}
                                </p>
                                
                                <!-- Rating & Stats -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <div class="flex text-yellow-400">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star text-xs"></i>
                                            @endfor
                                        </div>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">(4.8)</span>
                                    </div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        <i class="fas fa-download mr-1"></i>1.2k downloads
                                    </div>
                                </div>
                                
                                <!-- Action Button -->
                                <div class="pt-4 border-t border-slate-200 dark:border-slate-700">
                                    <div class="flex items-center justify-between">
                                        <div class="text-xl font-black text-gradient">
                                            ${{ number_format($ebook->price, 2) }}
                                        </div>
                                        <div class="flex space-x-2">
                                            <a href="{{ route('ebooks.show', $ebook->slug) }}" class="btn-secondary text-sm py-2 px-3 rounded-lg">
                                                Details
                                            </a>
                                            <button onclick="addToCart({{ $ebook->id }})" class="btn-primary text-sm py-2 px-3 rounded-lg">
                                                <i class="fas fa-cart-plus mr-1"></i>Buy Now
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-16">
                    {{ $ebooks->appends(request()->query())->links('components.pagination') }}
                </div>
            @else
                <!-- No Results -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gradient-to-br from-slate-200 to-slate-300 dark:from-slate-700 dark:to-slate-600 rounded-full flex items-center justify-center mx-auto mb-8">
                        <i class="fas fa-search text-3xl text-slate-400 dark:text-slate-500"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">No books found</h3>
                    <p class="text-slate-600 dark:text-slate-400 mb-8 max-w-md mx-auto">
                        @if(request('search') || request('category') || request('max_price'))
                            Try adjusting your search criteria or browse all books.
                        @else
                            It looks like we don't have any e-books available yet. Check back soon!
                        @endif
                    </p>
                    <a href="{{ route('ebooks.index') }}" class="btn-primary">
                        <i class="fas fa-arrow-left mr-2"></i>Browse All Books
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
                    document.getElementById('cart-count').textContent = data.cartCount;
                    const mobileCount = document.getElementById('cart-count-mobile');
                    if (mobileCount) mobileCount.textContent = data.cartCount;
                    
                    // Show success feedback
                    showNotification('Book added to cart!', 'success');
                } else {
                    showNotification('Error adding book to cart', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error adding book to cart', 'error');
            });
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