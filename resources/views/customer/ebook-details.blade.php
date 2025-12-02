<x-app-layout>
    <x-slot name="title">{{ $ebook->title }}</x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="mb-8">
                <ol class="flex items-center space-x-2 text-sm">
                    <li><a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-700">Home</a></li>
                    <li><span class="text-gray-500">/</span></li>
                    <li><a href="{{ route('ebooks.index') }}" class="text-indigo-600 hover:text-indigo-700">E-books</a></li>
                    <li><span class="text-gray-500">/</span></li>
                    <li><span class="text-gray-900">{{ $ebook->title }}</span></li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Book Cover and Images -->
                <div>
                    @if($ebook->cover_image)
                        <img src="{{ Storage::url($ebook->cover_image) }}" alt="{{ $ebook->title }}" 
                             class="w-full max-w-md mx-auto rounded-lg shadow-lg">
                    @else
                        <div class="w-full max-w-md mx-auto aspect-[3/4] bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg shadow-lg flex items-center justify-center">
                            <i class="fas fa-book text-white text-8xl"></i>
                        </div>
                    @endif
                </div>

                <!-- Book Details -->
                <div class="space-y-6">
                    <!-- Category Badge -->
                    <div>
                        <span class="inline-block bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $ebook->category->name }}
                        </span>
                    </div>

                    <!-- Title and Author -->
                    <div>
                        <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $ebook->title }}</h1>
                        <p class="text-xl text-gray-600">by {{ $ebook->author }}</p>
                    </div>

                    <!-- Price -->
                    <div>
                        <span class="text-4xl font-bold text-indigo-600">${{ $ebook->price }}</span>
                    </div>

                    <!-- Book Info -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-900 mb-3">Book Information</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            @if($ebook->pages)
                                <div>
                                    <span class="text-gray-600">Pages:</span>
                                    <span class="font-medium">{{ $ebook->pages }}</span>
                                </div>
                            @endif
                            @if($ebook->file_size)
                                <div>
                                    <span class="text-gray-600">File Size:</span>
                                    <span class="font-medium">{{ number_format($ebook->file_size / 1024 / 1024, 1) }} MB</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Description</h3>
                        <div class="prose text-gray-700">
                            {{ $ebook->description }}
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-4">
                        <button onclick="addToCart({{ $ebook->id }})" 
                                class="flex-1 bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                            <i class="fas fa-shopping-cart mr-2"></i>Add to Cart
                        </button>
                        <button class="px-6 py-3 border border-gray-300 rounded-lg font-semibold hover:bg-gray-50 transition">
                            <i class="fas fa-heart mr-2"></i>Wishlist
                        </button>
                    </div>
                </div>
            </div>

            <!-- Related E-books -->
            @if($relatedEbooks->count() > 0)
                <div class="mt-16">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">Related E-books</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($relatedEbooks as $related)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                                @if($related->cover_image)
                                    <img src="{{ Storage::url($related->cover_image) }}" alt="{{ $related->title }}" 
                                         class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gradient-to-br from-gray-400 to-gray-600 flex items-center justify-center">
                                        <i class="fas fa-book text-white text-3xl"></i>
                                    </div>
                                @endif
                                
                                <div class="p-4">
                                    <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2">{{ $related->title }}</h3>
                                    <p class="text-sm text-gray-600 mb-2">{{ $related->author }}</p>
                                    <div class="flex items-center justify-between">
                                        <span class="text-lg font-bold text-indigo-600">${{ $related->price }}</span>
                                        <a href="{{ route('ebooks.show', $related->slug) }}" 
                                           class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Related Blog Posts -->
            @if($ebook->blogPosts->count() > 0)
                <div class="mt-16">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">Related Articles</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($ebook->blogPosts as $post)
                            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                                @if($post->featured_image)
                                    <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" 
                                         class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                                        <i class="fas fa-newspaper text-white text-4xl"></i>
                                    </div>
                                @endif
                                
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">
                                        <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-indigo-600 transition">
                                            {{ $post->title }}
                                        </a>
                                    </h3>
                                    
                                    @if($post->excerpt)
                                        <p class="text-gray-600 mb-4 line-clamp-3">{{ $post->excerpt }}</p>
                                    @endif
                                    
                                    <a href="{{ route('blog.show', $post->slug) }}" 
                                       class="text-indigo-600 hover:text-indigo-700 font-medium">
                                        Read More →
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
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