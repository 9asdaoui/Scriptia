<x-app-layout>
    <x-slot name="title">{{ $post->title }}</x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="mb-8">
                <ol class="flex items-center space-x-2 text-sm">
                    <li><a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-700">Home</a></li>
                    <li><span class="text-gray-500">/</span></li>
                    <li><a href="{{ route('blog.index') }}" class="text-indigo-600 hover:text-indigo-700">Blog</a></li>
                    <li><span class="text-gray-500">/</span></li>
                    <li><span class="text-gray-900">{{ $post->title }}</span></li>
                </ol>
            </nav>

            <!-- Article Header -->
            <article class="bg-white rounded-lg shadow-lg overflow-hidden mb-12">
                @if($post->featured_image)
                    <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" 
                         class="w-full h-64 md:h-96 object-cover">
                @endif

                <div class="p-8">
                    <!-- Meta Info -->
                    <div class="flex items-center mb-6">
                        <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $post->category->name }}
                        </span>
                        <span class="mx-3 text-gray-300">•</span>
                        <span class="text-gray-600">{{ $post->published_at->format('F j, Y') }}</span>
                        <span class="mx-3 text-gray-300">•</span>
                        <span class="text-gray-600">by {{ $post->author->name }}</span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-4xl font-bold text-gray-900 mb-6">{{ $post->title }}</h1>

                    <!-- Excerpt -->
                    @if($post->excerpt)
                        <div class="text-xl text-gray-600 mb-8 italic border-l-4 border-indigo-500 pl-6">
                            {{ $post->excerpt }}
                        </div>
                    @endif

                    <!-- Content -->
                    <div class="prose prose-lg max-w-none">
                        {!! nl2br(e($post->content)) !!}
                    </div>

                    <!-- Related E-books -->
                    @if($post->ebooks->count() > 0)
                        <div class="mt-12 pt-8 border-t border-gray-200">
                            <h3 class="text-2xl font-bold text-gray-900 mb-6">Featured E-books</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($post->ebooks as $ebook)
                                    <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition">
                                        <div class="flex items-center space-x-4">
                                            @if($ebook->cover_image)
                                                <img src="{{ Storage::url($ebook->cover_image) }}" alt="{{ $ebook->title }}" 
                                                     class="w-12 h-16 object-cover rounded flex-shrink-0">
                                            @else
                                                <div class="w-12 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded flex items-center justify-center flex-shrink-0">
                                                    <i class="fas fa-book text-white text-sm"></i>
                                                </div>
                                            @endif
                                            <div class="flex-1 min-w-0">
                                                <h4 class="font-semibold text-gray-900 text-sm truncate">{{ $ebook->title }}</h4>
                                                <p class="text-xs text-gray-600 mb-1">{{ $ebook->author }}</p>
                                                <p class="text-sm font-bold text-indigo-600">${{ $ebook->price }}</p>
                                            </div>
                                        </div>
                                        <a href="{{ route('ebooks.show', $ebook->slug) }}" 
                                           class="block mt-3 text-center bg-indigo-600 text-white py-2 rounded text-sm hover:bg-indigo-700 transition">
                                            View Details
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </article>

            <!-- Related Posts -->
            @if($relatedPosts->count() > 0)
                <div class="mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">Related Articles</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        @foreach($relatedPosts as $relatedPost)
                            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                                @if($relatedPost->featured_image)
                                    <img src="{{ Storage::url($relatedPost->featured_image) }}" alt="{{ $relatedPost->title }}" 
                                         class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                                        <i class="fas fa-newspaper text-white text-4xl"></i>
                                    </div>
                                @endif

                                <div class="p-6">
                                    <div class="text-sm text-gray-600 mb-2">{{ $relatedPost->published_at->format('M d, Y') }}</div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                        <a href="{{ route('blog.show', $relatedPost->slug) }}" class="hover:text-indigo-600 transition">
                                            {{ $relatedPost->title }}
                                        </a>
                                    </h3>
                                    @if($relatedPost->excerpt)
                                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $relatedPost->excerpt }}</p>
                                    @endif
                                    <a href="{{ route('blog.show', $relatedPost->slug) }}" 
                                       class="text-indigo-600 hover:text-indigo-700 font-medium text-sm">
                                        Read More →
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Back to Blog -->
            <div class="text-center">
                <a href="{{ route('blog.index') }}" 
                   class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-md font-medium text-gray-700 bg-white hover:bg-gray-50 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Blog
                </a>
            </div>
        </div>
    </div>
</x-app-layout>