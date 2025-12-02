@extends('layouts.admin')

@section('title', 'E-book Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $ebook->title }}</h1>
            <p class="mt-2 text-sm text-gray-700">by {{ $ebook->author }}</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none space-x-3">
            <a href="{{ route('ebooks.show', $ebook->slug) }}" target="_blank" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                <i class="fas fa-external-link-alt mr-2"></i>
                View on Site
            </a>
            <a href="{{ route('admin.ebooks.edit', $ebook) }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                <i class="fas fa-edit mr-2"></i>
                Edit E-book
            </a>
            <a href="{{ route('admin.ebooks.index') }}" class="inline-flex items-center rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to E-books
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                
                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Title</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $ebook->title }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Author</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $ebook->author }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Price</dt>
                        <dd class="mt-1 text-sm text-gray-900">${{ number_format($ebook->price, 2) }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Category</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                {{ $ebook->category->name ?? 'No Category' }}
                            </span>
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1">
                            @if($ebook->is_active)
                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                    <svg class="mr-1.5 h-2 w-2 fill-green-500" viewBox="0 0 6 6" aria-hidden="true">
                                        <circle cx="3" cy="3" r="3" />
                                    </svg>
                                    Active
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">
                                    <svg class="mr-1.5 h-2 w-2 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                                        <circle cx="3" cy="3" r="3" />
                                    </svg>
                                    Inactive
                                </span>
                            @endif
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Slug</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $ebook->slug }}</dd>
                    </div>
                    
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Created</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $ebook->created_at->format('M j, Y \a\t g:i A') }}</dd>
                    </div>
                    
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $ebook->updated_at->format('M j, Y \a\t g:i A') }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Description -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Description</h3>
                <div class="prose max-w-none">
                    <p class="text-gray-700 whitespace-pre-line">{{ $ebook->description }}</p>
                </div>
            </div>

            <!-- Preview Text -->
            @if($ebook->preview_text)
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Preview Text</h3>
                <div class="prose max-w-none">
                    <p class="text-gray-700 whitespace-pre-line">{{ $ebook->preview_text }}</p>
                </div>
            </div>
            @endif

            <!-- Sales Statistics -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Sales Statistics</h3>
                
                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-3">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Total Sales</dt>
                        <dd class="mt-1 text-2xl font-semibold text-gray-900">{{ $ebook->orderItems()->count() }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Revenue Generated</dt>
                        <dd class="mt-1 text-2xl font-semibold text-gray-900">
                            ${{ number_format($ebook->orderItems()->join('orders', 'order_items.order_id', '=', 'orders.id')->where('orders.payment_status', 'completed')->sum('order_items.price'), 2) }}
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Downloads</dt>
                        <dd class="mt-1 text-2xl font-semibold text-gray-900">{{ $ebook->downloads()->count() }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Cover Image -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Cover Image</h3>
                @if($ebook->cover_image)
                    <img src="{{ Storage::url($ebook->cover_image) }}" alt="{{ $ebook->title }}" class="w-full rounded-lg shadow-sm">
                @else
                    <div class="aspect-[3/4] bg-gray-300 rounded-lg flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-book text-4xl text-gray-500 mb-2"></i>
                            <p class="text-sm text-gray-500">No cover image</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- File Information -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">File Information</h3>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">PDF File</span>
                        <span class="text-sm text-gray-900">
                            @if($ebook->file_path)
                                <i class="fas fa-check-circle text-green-500"></i> Available
                            @else
                                <i class="fas fa-times-circle text-red-500"></i> Missing
                            @endif
                        </span>
                    </div>
                    
                    @if($ebook->file_size)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">File Size</span>
                        <span class="text-sm text-gray-900">{{ number_format($ebook->file_size / 1024 / 1024, 2) }} MB</span>
                    </div>
                    @endif
                    
                    @if($ebook->pages)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Pages</span>
                        <span class="text-sm text-gray-900">{{ $ebook->pages }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
                
                <div class="space-y-3">
                    <a href="{{ route('admin.ebooks.edit', $ebook) }}" class="w-full inline-flex items-center justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                        <i class="fas fa-edit mr-2"></i>
                        Edit E-book
                    </a>
                    
                    @if($ebook->is_active)
                        <form method="POST" action="{{ route('admin.ebooks.update', $ebook) }}" class="w-full">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="title" value="{{ $ebook->title }}">
                            <input type="hidden" name="author" value="{{ $ebook->author }}">
                            <input type="hidden" name="description" value="{{ $ebook->description }}">
                            <input type="hidden" name="price" value="{{ $ebook->price }}">
                            <input type="hidden" name="category_id" value="{{ $ebook->category_id }}">
                            <input type="hidden" name="is_active" value="0">
                            <button type="submit" class="w-full inline-flex items-center justify-center rounded-md bg-yellow-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-yellow-500">
                                <i class="fas fa-pause mr-2"></i>
                                Deactivate
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.ebooks.update', $ebook) }}" class="w-full">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="title" value="{{ $ebook->title }}">
                            <input type="hidden" name="author" value="{{ $ebook->author }}">
                            <input type="hidden" name="description" value="{{ $ebook->description }}">
                            <input type="hidden" name="price" value="{{ $ebook->price }}">
                            <input type="hidden" name="category_id" value="{{ $ebook->category_id }}">
                            <input type="hidden" name="is_active" value="1">
                            <button type="submit" class="w-full inline-flex items-center justify-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
                                <i class="fas fa-play mr-2"></i>
                                Activate
                            </button>
                        </form>
                    @endif
                    
                    <form method="POST" action="{{ route('admin.ebooks.destroy', $ebook) }}" onsubmit="return confirm('Are you sure you want to delete this e-book? This action cannot be undone.')" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                            <i class="fas fa-trash mr-2"></i>
                            Delete E-book
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection