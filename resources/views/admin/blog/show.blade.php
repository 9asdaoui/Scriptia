@extends('layouts.admin')

@section('title', 'View Blog Post')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.blog.index') }}" 
               class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $blog->title }}</h1>
                <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Created {{ $blog->created_at ? $blog->created_at->format('F j, Y \a\t g:i A') : 'Unknown' }}</p>
            </div>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <a href="{{ route('admin.blog.edit', $blog) }}" 
               class="btn-primary inline-flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Post
            </a>
            <form method="POST" action="{{ route('admin.blog.toggle-publish', $blog) }}" class="inline">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-secondary inline-flex items-center">
                    @if($blog->is_published)
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18 21l-5.197-5.197m0 0L5.636 5.636M18.364 18.364L12.803 15.803"></path>
                        </svg>
                        Unpublish
                    @else
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Publish
                    @endif
                </button>
            </form>
        </div>
    </div>

    <!-- Status and Meta Info -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Featured Image -->
            @if($blog->featured_image)
            <div class="card-enhanced">
                <div class="aspect-w-16 aspect-h-9">
                    <img class="w-full h-64 object-cover rounded-t-lg" 
                         src="{{ Storage::url($blog->featured_image) }}" 
                         alt="{{ $blog->title }}">
                </div>
            </div>
            @endif

            <!-- Content -->
            <div class="card-enhanced">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Post Content</h2>
                    
                    @if($blog->excerpt)
                    <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border-l-4 border-blue-400">
                        <h3 class="text-sm font-medium text-blue-800 dark:text-blue-200 mb-2">Excerpt</h3>
                        <p class="text-sm text-blue-700 dark:text-blue-300">{{ $blog->excerpt }}</p>
                    </div>
                    @endif

                    <div class="prose dark:prose-invert max-w-none">
                        {!! nl2br(e($blog->content)) !!}
                    </div>
                </div>
            </div>

            <!-- Related E-books -->
            @if($blog->ebooks->count() > 0)
            <div class="card-enhanced">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Related E-books</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($blog->ebooks as $ebook)
                        <div class="flex items-center space-x-3 p-3 border border-gray-200 dark:border-gray-700 rounded-lg">
                            @if($ebook->cover_image)
                                <img class="w-12 h-16 object-cover rounded" 
                                     src="{{ Storage::url($ebook->cover_image) }}" 
                                     alt="{{ $ebook->title }}">
                            @else
                                <div class="w-12 h-16 bg-gray-300 dark:bg-gray-600 rounded flex items-center justify-center">
                                    <svg class="w-6 h-6 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h3 class="text-sm font-medium text-gray-900 dark:text-white">{{ $ebook->title }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">${{ $ebook->price }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Post Status -->
            <div class="card-enhanced">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Status</h2>
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Publication Status</dt>
                            <dd class="mt-1">
                                @if($blog->is_published)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                        Published
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 000 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                                        </svg>
                                        Draft
                                    </span>
                                @endif
                            </dd>
                        </div>

                        @if($blog->published_at)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Published Date</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                {{ $blog->published_at->format('F j, Y \a\t g:i A') }}
                            </dd>
                        </div>
                        @endif

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Modified</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                {{ $blog->updated_at ? $blog->updated_at->format('F j, Y \a\t g:i A') : 'Unknown' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Slug</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white font-mono bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded">
                                {{ $blog->slug }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Author Info -->
            <div class="card-enhanced">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Author</h2>
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-white">
                                    {{ substr($blog->author->name, 0, 1) }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $blog->author->name }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $blog->author->email }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category Info -->
            <div class="card-enhanced">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Category</h2>
                    <div class="space-y-2">
                        <div class="inline-flex items-center px-3 py-2 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            {{ $blog->category->name }}
                        </div>
                        @if($blog->category->description)
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                            {{ $blog->category->description }}
                        </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- SEO Info -->
            @if($blog->meta_title || $blog->meta_description)
            <div class="card-enhanced">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">SEO Information</h2>
                    <dl class="space-y-4">
                        @if($blog->meta_title)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Meta Title</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                {{ $blog->meta_title }}
                            </dd>
                            <dd class="text-xs text-gray-500 dark:text-gray-400">
                                {{ strlen($blog->meta_title) }}/60 characters
                            </dd>
                        </div>
                        @endif

                        @if($blog->meta_description)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Meta Description</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                {{ $blog->meta_description }}
                            </dd>
                            <dd class="text-xs text-gray-500 dark:text-gray-400">
                                {{ strlen($blog->meta_description) }}/160 characters
                            </dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="card-enhanced">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Quick Actions</h2>
                    <div class="space-y-3">
                        <a href="{{ route('admin.blog.edit', $blog) }}" 
                           class="w-full btn-primary text-center">
                            Edit Post
                        </a>
                        
                        <form method="POST" action="{{ route('admin.blog.toggle-publish', $blog) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full btn-secondary">
                                {{ $blog->is_published ? 'Unpublish Post' : 'Publish Post' }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.blog.destroy', $blog) }}" 
                              onsubmit="return confirm('Are you sure you want to delete this post? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200">
                                Delete Post
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection