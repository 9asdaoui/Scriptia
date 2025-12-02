<x-app-layout>
    <x-slot name="title">Blog</x-slot>

    <div class="py-8 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 data-aos="fade-up" class="text-5xl font-black text-gradient mb-6">Reading Insights</h1>
                <p data-aos="fade-up" data-aos-delay="200" class="text-2xl text-slate-600 max-w-3xl mx-auto">Discover book reviews, reading tips, and literary insights from our community</p>
            </div>

            <!-- Search and Filter -->
            <div data-aos="fade-up" data-aos-delay="400" class="card-enhanced rounded-2xl p-6 mb-8">
                <form method="GET" class="flex flex-col md:flex-row gap-4">
                    <!-- Search -->
                    <div class="flex-1">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Search articles..." 
                               class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <!-- Category -->
                    <div class="md:w-48">
                        <select name="category" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                </form>
            </div>

            @if($posts->count() > 0)
                <!-- Blog Posts -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    @foreach($posts as $post)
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
                                <!-- Meta Info -->
                                <div class="flex items-center mb-3 text-sm">
                                    <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full font-medium">
                                        {{ $post->category->name }}
                                    </span>
                                    <span class="mx-2 text-gray-300">•</span>
                                    <span class="text-gray-600">{{ $post->published_at->format('M d, Y') }}</span>
                                </div>

                                <!-- Title -->
                                <h3 class="text-xl font-semibold text-gray-900 mb-3 line-clamp-2">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-indigo-600 transition">
                                        {{ $post->title }}
                                    </a>
                                </h3>

                                <!-- Excerpt -->
                                @if($post->excerpt)
                                    <p class="text-gray-600 mb-4 line-clamp-3">{{ $post->excerpt }}</p>
                                @endif

                                <!-- Author and Read More -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <span class="text-sm text-gray-500">by {{ $post->author->name }}</span>
                                    </div>
                                    <a href="{{ route('blog.show', $post->slug) }}" 
                                       class="text-indigo-600 hover:text-indigo-700 font-medium">
                                        Read More →
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                {{ $posts->appends(request()->query())->links() }}
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <i class="fas fa-newspaper text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No articles found</h3>
                    <p class="text-gray-600 mb-4">Try adjusting your search criteria or browse all categories.</p>
                    <a href="{{ route('blog.index') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition">
                        View All Articles
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>