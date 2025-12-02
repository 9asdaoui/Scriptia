<x-app-layout>
    <x-slot name="title">Welcome to {{ config('app.name') }}</x-slot>
    
    <!-- Hero Section -->
    <div class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600">
            <div class="absolute inset-0 opacity-20">
                <div class="floating-shapes">
                    <div class="shape shape-1"></div>
                    <div class="shape shape-2"></div>
                    <div class="shape shape-3"></div>
                    <div class="shape shape-4"></div>
                    <div class="shape shape-5"></div>
                </div>
            </div>
        </div>
        
        <!-- Hero Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 text-center">
            <div x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 100)" class="space-y-8">
                <h1 data-aos="fade-up" data-aos-duration="1000" class="text-5xl md:text-7xl lg:text-8xl font-black mb-6">
                    <span class="block text-white mb-2 drop-shadow-2xl">Your Digital</span>
                    <span class="block bg-gradient-to-r from-yellow-400 via-pink-500 to-red-500 bg-clip-text text-transparent animate-pulse drop-shadow-2xl">Library Awaits</span>
                </h1>
                
                <p data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000" class="text-xl md:text-2xl lg:text-3xl mb-12 text-white/90 max-w-4xl mx-auto leading-relaxed drop-shadow-lg">
                    Discover thousands of <span class="font-semibold text-yellow-300 animate-bounce">premium e-books</span> with instant delivery, 
                    <span class="font-semibold text-pink-300 animate-pulse">secure downloads</span>, and an immersive reading experience
                </p>
                
                <div data-aos="fade-up" data-aos-delay="600" data-aos-duration="1000" class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <a href="{{ route('ebooks.index') }}" class="group relative px-8 py-4 bg-white text-indigo-600 rounded-2xl font-bold text-lg shadow-2xl hover:shadow-white/25 transform hover:scale-105 transition-all duration-300 overflow-hidden">
                        <span class="relative z-10 flex items-center space-x-2">
                            <i class="fas fa-book-open"></i>
                            <span>Browse E-books</span>
                            <i class="fas fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                        <span class="absolute inset-0 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20 font-bold">
                            <i class="fas fa-book-open mr-2"></i>Browse E-books<i class="fas fa-arrow-right ml-2"></i>
                        </span>
                    </a>
                    
                    @guest
                        <a href="{{ route('register') }}" class="group px-8 py-4 border-2 border-white text-white rounded-2xl font-bold text-lg hover:bg-white hover:text-indigo-600 transform hover:scale-105 transition-all duration-300 shadow-2xl hover:shadow-white/25">
                            <span class="flex items-center space-x-2">
                                <i class="fas fa-rocket"></i>
                                <span>Get Started Free</span>
                            </span>
                        </a>
                    @endguest
                </div>
                
                <!-- Stats Section -->
                <div x-show="loaded" x-transition:enter="transition ease-out duration-1000 delay-700" x-transition:enter-start="opacity-0 transform translate-y-12" x-transition:enter-end="opacity-100 transform translate-y-0" class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-16 pt-16 border-t border-white/20">
                    <div class="text-center group cursor-pointer">
                        <div class="text-3xl md:text-4xl font-bold text-white mb-2 group-hover:text-yellow-300 transition-colors">10K+</div>
                        <div class="text-white/80 group-hover:text-white transition-colors">E-books</div>
                    </div>
                    <div class="text-center group cursor-pointer">
                        <div class="text-3xl md:text-4xl font-bold text-white mb-2 group-hover:text-pink-300 transition-colors">50K+</div>
                        <div class="text-white/80 group-hover:text-white transition-colors">Happy Readers</div>
                    </div>
                    <div class="text-center group cursor-pointer">
                        <div class="text-3xl md:text-4xl font-bold text-white mb-2 group-hover:text-blue-300 transition-colors">24/7</div>
                        <div class="text-white/80 group-hover:text-white transition-colors">Support</div>
                    </div>
                    <div class="text-center group cursor-pointer">
                        <div class="text-3xl md:text-4xl font-bold text-white mb-2 group-hover:text-green-300 transition-colors">100%</div>
                        <div class="text-white/80 group-hover:text-white transition-colors">Secure</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white animate-bounce">
            <i class="fas fa-chevron-down text-2xl opacity-60"></i>
        </div>
    </div>

    <!-- Featured E-books -->
    @if($featuredEbooks->count() > 0)
    <div class="py-24 relative overflow-hidden">
        <!-- Section Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50"></div>
        <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-indigo-100/50 to-transparent"></div>
        <!-- Floating shapes -->
        <div class="absolute top-20 left-10 w-32 h-32 bg-purple-200 rounded-full opacity-30 blur-xl animate-float"></div>
        <div class="absolute bottom-20 right-10 w-40 h-40 bg-blue-200 rounded-full opacity-30 blur-xl animate-float" style="animation-delay: 2s;"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 data-aos="fade-up" data-aos-duration="1000" class="text-4xl md:text-5xl font-black text-gradient mb-6">
                    Featured E-books
                </h2>
                <p data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000" class="text-xl text-slate-600 max-w-3xl mx-auto">
                    Hand-picked selections from our premium collection, curated by reading experts
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" x-data="{ inView: false }" x-intersect="inView = true">
                @foreach($featuredEbooks as $index => $ebook)
                <div x-show="inView" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 transform translate-y-12 scale-95" x-transition:enter-end="opacity-100 transform translate-y-0 scale-100" style="transition-delay: {{ $index * 100 }}ms" class="card-enhanced group overflow-hidden">
                    <!-- Book Cover -->
                    <div class="relative h-64 overflow-hidden">
                        @if($ebook->cover_image)
                            <img src="{{ Storage::url($ebook->cover_image) }}" alt="{{ $ebook->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center">
                                <i class="fas fa-book text-white text-5xl opacity-80"></i>
                            </div>
                        @endif
                        
                        <!-- Overlay with Category -->
                        <div class="absolute top-4 left-4">
                            @if($ebook->category)
                                <span class="px-3 py-1 bg-white/90 dark:bg-slate-800/90 text-indigo-600 dark:text-indigo-400 text-sm font-semibold rounded-full backdrop-blur-sm shadow-lg">
                                    {{ $ebook->category->name }}
                                </span>
                            @endif
                        </div>
                        
                        <!-- Price Badge -->
                        <div class="absolute top-4 right-4">
                            <div class="px-3 py-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-full shadow-lg">
                                ${{ number_format($ebook->price, 2) }}
                            </div>
                        </div>
                        
                        <!-- Hover Actions -->
                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center space-x-4">
                            <a href="{{ route('ebooks.show', $ebook->slug) }}" class="px-4 py-2 bg-white/90 text-slate-800 rounded-xl font-semibold hover:bg-white transform hover:scale-105 transition-all duration-200">
                                <i class="fas fa-eye mr-2"></i>View
                            </a>
                            <button onclick="addToCart({{ $ebook->id }})" class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-semibold hover:from-indigo-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 shadow-lg">
                                <i class="fas fa-cart-plus mr-2"></i>Add
                            </button>
                        </div>
                    </div>
                    
                    <!-- Book Details -->
                    <div class="p-6 space-y-4">
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2 line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                {{ $ebook->title }}
                            </h3>
                            <p class="text-slate-600 dark:text-slate-400 font-medium">by {{ $ebook->author }}</p>
                        </div>
                        
                        <p class="text-slate-700 dark:text-slate-300 text-sm line-clamp-3 leading-relaxed">
                            {{ $ebook->description }}
                        </p>
                        
                        <!-- Rating Stars (placeholder) -->
                        <div class="flex items-center space-x-2">
                            <div class="flex text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-sm"></i>
                                @endfor
                            </div>
                            <span class="text-sm text-slate-500 dark:text-slate-400">(4.8)</span>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between pt-4 border-t border-slate-200 dark:border-slate-700">
                            <div class="text-2xl font-black text-gradient">
                                ${{ number_format($ebook->price, 2) }}
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('ebooks.show', $ebook->slug) }}" class="btn-secondary text-sm py-2 px-4">
                                    Details
                                </a>
                                <button onclick="addToCart({{ $ebook->id }})" class="btn-primary text-sm py-2 px-4">
                                    <i class="fas fa-cart-plus mr-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- View All Button -->
            <div class="text-center mt-16">
                <a href="{{ route('ebooks.index') }}" class="btn-primary text-lg">
                    <i class="fas fa-book-open mr-2"></i>
                    Explore All E-books
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent E-books -->
    @if($recentEbooks->count() > 0)
    <div class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Latest Additions</h2>
                <p class="text-lg text-gray-600">Fresh content added to our collection</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($recentEbooks as $ebook)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    @if($ebook->cover_image)
                        <img src="{{ Storage::url($ebook->cover_image) }}" alt="{{ $ebook->title }}" class="w-full h-40 object-cover">
                    @else
                        <div class="w-full h-40 bg-gradient-to-br from-gray-400 to-gray-600 flex items-center justify-center">
                            <i class="fas fa-book text-white text-3xl"></i>
                        </div>
                    @endif
                    
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2">{{ $ebook->title }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $ebook->author }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-indigo-600">${{ $ebook->price }}</span>
                            <a href="{{ route('ebooks.show', $ebook->slug) }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">
                                View
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Blog Posts -->
    @if($recentBlogPosts->count() > 0)
    <div class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Latest from Our Blog</h2>
                <p class="text-lg text-gray-600">Insights, reviews, and reading recommendations</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($recentBlogPosts as $post)
                <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    @if($post->featured_image)
                        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-4xl"></i>
                        </div>
                    @endif
                    
                    <div class="p-6">
                        <div class="flex items-center mb-3">
                            <span class="text-sm text-indigo-600 font-medium">{{ $post->category->name }}</span>
                            <span class="mx-2 text-gray-300">•</span>
                            <span class="text-sm text-gray-600">{{ $post->published_at->format('M d, Y') }}</span>
                        </div>
                        
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">
                            <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-indigo-600 transition">
                                {{ $post->title }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 mb-4 line-clamp-3">{{ $post->excerpt }}</p>
                        
                        <a href="{{ route('blog.show', $post->slug) }}" class="text-indigo-600 hover:text-indigo-700 font-medium">
                            Read More →
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- CTA Section -->
    <div class="bg-indigo-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Ready to Start Reading?</h2>
            <p class="text-xl text-indigo-100 mb-8">Join thousands of readers who trust us for their digital library needs</p>
            @guest
                <a href="{{ route('register') }}" class="bg-white text-indigo-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Create Free Account
                </a>
            @else
                <a href="{{ route('ebooks.index') }}" class="bg-white text-indigo-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Browse E-books
                </a>
            @endauth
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
                    
                    // Show success message
                    alert('Product added to cart!');
                } else {
                    alert('Error adding product to cart');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding product to cart');
            });
        }
    </script>
    @endpush
</x-app-layout>