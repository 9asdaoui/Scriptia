@extends('layouts.admin')

@section('title', 'Edit Blog Post')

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
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit Blog Post</h1>
                <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Last updated {{ $blog->updated_at ? $blog->updated_at->format('F j, Y \a\t g:i A') : 'Never' }}</p>
            </div>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('admin.blog.show', $blog) }}" 
               class="btn-secondary inline-flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Preview
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.blog.update', $blog) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="card-enhanced">
                    <div class="p-6">
                        <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-6">Basic Information</h2>
                        
                        <!-- Title -->
                        <div class="mb-6">
                            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Title <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   value="{{ old('title', $blog->title) }}"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('title') border-red-500 @enderror"
                                   placeholder="Enter blog post title..."
                                   required>
                            @error('title')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Slug -->
                        <div class="mb-6">
                            <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Slug
                                <span class="text-gray-500 text-xs">(Leave empty to auto-generate from title)</span>
                            </label>
                            <input type="text" 
                                   name="slug" 
                                   id="slug" 
                                   value="{{ old('slug', $blog->slug) }}"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('slug') border-red-500 @enderror"
                                   placeholder="blog-post-url-slug">
                            @error('slug')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Excerpt -->
                        <div class="mb-6">
                            <label for="excerpt" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Excerpt
                                <span class="text-gray-500 text-xs">(Brief description for listings)</span>
                            </label>
                            <textarea name="excerpt" 
                                      id="excerpt" 
                                      rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('excerpt') border-red-500 @enderror"
                                      placeholder="Brief description of the blog post...">{{ old('excerpt', $blog->excerpt) }}</textarea>
                            @error('excerpt')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="card-enhanced">
                    <div class="p-6">
                        <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Content <span class="text-red-500">*</span>
                        </label>
                        <textarea name="content" 
                                  id="content" 
                                  rows="20"
                                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('content') border-red-500 @enderror"
                                  placeholder="Write your blog post content here..."
                                  required>{{ old('content', $blog->content) }}</textarea>
                        @error('content')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- SEO Settings -->
                <div class="card-enhanced">
                    <div class="p-6">
                        <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-6">SEO Settings</h2>
                        
                        <!-- Meta Title -->
                        <div class="mb-6">
                            <label for="meta_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Meta Title
                                <span class="text-gray-500 text-xs">(Recommended: 50-60 characters)</span>
                            </label>
                            <input type="text" 
                                   name="meta_title" 
                                   id="meta_title" 
                                   value="{{ old('meta_title', $blog->meta_title) }}"
                                   maxlength="60"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('meta_title') border-red-500 @enderror"
                                   placeholder="SEO title for search engines...">
                            <div class="flex justify-between mt-1">
                                @error('meta_title')
                                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-gray-500 dark:text-gray-400 ml-auto">
                                    <span id="meta-title-count">{{ strlen($blog->meta_title ?? '') }}</span>/60 characters
                                </p>
                            </div>
                        </div>

                        <!-- Meta Description -->
                        <div class="mb-6">
                            <label for="meta_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Meta Description
                                <span class="text-gray-500 text-xs">(Recommended: 150-160 characters)</span>
                            </label>
                            <textarea name="meta_description" 
                                      id="meta_description" 
                                      rows="3"
                                      maxlength="160"
                                      class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('meta_description') border-red-500 @enderror"
                                      placeholder="SEO description for search engines...">{{ old('meta_description', $blog->meta_description) }}</textarea>
                            <div class="flex justify-between mt-1">
                                @error('meta_description')
                                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-gray-500 dark:text-gray-400 ml-auto">
                                    <span id="meta-description-count">{{ strlen($blog->meta_description ?? '') }}</span>/160 characters
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Publishing Options -->
                <div class="card-enhanced">
                    <div class="p-6">
                        <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-6">Publishing</h2>
                        
                        <!-- Publication Status -->
                        <div class="mb-6">
                            <div class="flex items-center">
                                <input type="hidden" name="is_published" value="0">
                                <input type="checkbox" 
                                       name="is_published" 
                                       id="is_published" 
                                       value="1"
                                       {{ old('is_published', $blog->is_published) ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="is_published" class="ml-2 block text-sm text-gray-900 dark:text-white">
                                    Published
                                </label>
                            </div>
                        </div>

                        <!-- Published Date -->
                        <div class="mb-6">
                            <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Published Date
                            </label>
                            <input type="datetime-local" 
                                   name="published_at" 
                                   id="published_at" 
                                   value="{{ old('published_at', $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : '') }}"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('published_at') border-red-500 @enderror">
                            @error('published_at')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Post Details -->
                <div class="card-enhanced">
                    <div class="p-6">
                        <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-6">Post Details</h2>
                        
                        <!-- Author -->
                        <div class="mb-6">
                            <label for="author_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Author <span class="text-red-500">*</span>
                            </label>
                            <select name="author_id" 
                                    id="author_id" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('author_id') border-red-500 @enderror"
                                    required>
                                <option value="">Select Author</option>
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}" 
                                            {{ old('author_id', $blog->author_id) == $author->id ? 'selected' : '' }}>
                                        {{ $author->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('author_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="mb-6">
                            <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Category <span class="text-red-500">*</span>
                            </label>
                            <select name="category_id" 
                                    id="category_id" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('category_id') border-red-500 @enderror"
                                    required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                            {{ old('category_id', $blog->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Current Featured Image -->
                @if($blog->featured_image)
                <div class="card-enhanced">
                    <div class="p-6">
                        <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Current Featured Image</h2>
                        <div class="mb-4">
                            <img class="w-full h-32 object-cover rounded-md" 
                                 src="{{ Storage::url($blog->featured_image) }}" 
                                 alt="{{ $blog->title }}">
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Upload a new image to replace the current one.</p>
                    </div>
                </div>
                @endif

                <!-- Featured Image -->
                <div class="card-enhanced">
                    <div class="p-6">
                        <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-6">
                            {{ $blog->featured_image ? 'Change Featured Image' : 'Featured Image' }}
                        </h2>
                        
                        <div class="mb-4">
                            <label for="featured_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Upload New Image
                            </label>
                            <input type="file" 
                                   name="featured_image" 
                                   id="featured_image" 
                                   accept="image/*"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white @error('featured_image') border-red-500 @enderror">
                            @error('featured_image')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Image Preview -->
                        <div id="image-preview" class="hidden">
                            <img id="preview-img" class="w-full h-32 object-cover rounded-md" alt="Preview">
                            <button type="button" 
                                    id="remove-image" 
                                    class="mt-2 text-sm text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">
                                Remove New Image
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Related E-books -->
                <div class="card-enhanced">
                    <div class="p-6">
                        <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-6">Related E-books</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Select e-books to associate with this blog post.</p>
                        
                        <div class="space-y-2 max-h-40 overflow-y-auto">
                            @forelse(\App\Models\Ebook::all() as $ebook)
                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           name="ebook_ids[]" 
                                           value="{{ $ebook->id }}" 
                                           id="ebook_{{ $ebook->id }}"
                                           {{ in_array($ebook->id, old('ebook_ids', $blog->ebooks->pluck('id')->toArray())) ? 'checked' : '' }}
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <label for="ebook_{{ $ebook->id }}" class="ml-2 block text-sm text-gray-900 dark:text-white">
                                        {{ $ebook->title }}
                                    </label>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400">No e-books available</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card-enhanced">
                    <div class="p-6">
                        <div class="space-y-3">
                            <button type="submit" class="w-full btn-primary">
                                Update Post
                            </button>
                            
                            <a href="{{ route('admin.blog.show', $blog) }}" 
                               class="w-full btn-secondary text-center block">
                                View Post
                            </a>
                            
                            <a href="{{ route('admin.blog.index') }}" 
                               class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200 text-center block">
                               Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counters
    const metaTitleInput = document.getElementById('meta_title');
    const metaTitleCount = document.getElementById('meta-title-count');
    const metaDescInput = document.getElementById('meta_description');
    const metaDescCount = document.getElementById('meta-description-count');

    if (metaTitleInput && metaTitleCount) {
        metaTitleInput.addEventListener('input', function() {
            metaTitleCount.textContent = this.value.length;
        });
    }

    if (metaDescInput && metaDescCount) {
        metaDescInput.addEventListener('input', function() {
            metaDescCount.textContent = this.value.length;
        });
    }

    // Auto-generate slug from title (but respect existing slug)
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    const originalSlug = slugInput.value;
    
    if (titleInput && slugInput) {
        titleInput.addEventListener('input', function() {
            // Only auto-generate if user hasn't manually changed slug or if it matches the original
            if (!slugInput.dataset.userModified || slugInput.value === originalSlug) {
                const slug = this.value
                    .toLowerCase()
                    .replace(/[^a-z0-9 -]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .trim();
                slugInput.value = slug;
            }
        });

        slugInput.addEventListener('input', function() {
            if (this.value !== originalSlug) {
                this.dataset.userModified = 'true';
            }
        });
    }

    // Image preview
    const imageInput = document.getElementById('featured_image');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const removeImageBtn = document.getElementById('remove-image');

    if (imageInput && imagePreview && previewImg) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        if (removeImageBtn) {
            removeImageBtn.addEventListener('click', function() {
                imageInput.value = '';
                imagePreview.classList.add('hidden');
            });
        }
    }
});
</script>
@endsection
