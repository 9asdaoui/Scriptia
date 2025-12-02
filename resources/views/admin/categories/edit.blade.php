@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Category</h1>
            <p class="mt-2 text-sm text-gray-700">Update category information</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none space-x-3">
            <a href="{{ route('admin.categories.show', $category) }}" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                <i class="fas fa-eye mr-2"></i>
                View Category
            </a>
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Categories
            </a>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white shadow rounded-lg">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="p-6">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Category Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">
                        Category Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name', $category->name) }}"
                           placeholder="Enter category name"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('name') border-red-300 @enderror"
                           required>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-sm text-gray-500">
                        Current slug: <code class="bg-gray-100 px-2 py-1 rounded text-xs font-mono">{{ $category->slug }}</code>
                        @if(old('name') && old('name') !== $category->name)
                            (will be updated if name changes)
                        @endif
                    </p>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">
                        Description
                    </label>
                    <textarea name="description" 
                              id="description" 
                              rows="4"
                              placeholder="Enter a brief description of this category (optional)"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('description') border-red-300 @enderror">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-sm text-gray-500">
                        Optional description to help customers understand what this category contains.
                    </p>
                </div>

                <!-- Status -->
                <div class="flex items-center">
                    <div class="flex h-6 items-center">
                        <input type="checkbox" 
                               name="is_active" 
                               id="is_active" 
                               value="1"
                               {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                    </div>
                    <div class="ml-3">
                        <label for="is_active" class="block text-sm font-medium text-gray-700">
                            Active Category
                        </label>
                        <p class="text-sm text-gray-500">
                            Active categories are visible to customers and can be used for organizing e-books.
                            @if($category->ebooks()->count() > 0)
                                <br><strong>Note:</strong> This category contains {{ $category->ebooks()->count() }} e-book(s).
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Category Statistics (Read-only info) -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Category Statistics</h4>
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-2 sm:grid-cols-3">
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">E-books</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $category->ebooks()->count() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Active E-books</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $category->ebooks()->where('is_active', true)->count() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Created</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $category->created_at->format('M j, Y') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('admin.categories.show', $category) }}" 
                   class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                    <i class="fas fa-save mr-2"></i>
                    Update Category
                </button>
            </div>
        </form>
        
        <!-- Delete Form (separate from update form) -->
        @if($category->ebooks()->count() === 0)
        <div class="mt-6 pt-6 border-t border-gray-200">
            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline-block"
                  onsubmit="return confirm('Are you sure you want to delete this category? This action cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                    <i class="fas fa-trash mr-2"></i>
                    Delete Category
                </button>
            </form>
        </div>
        @endif
    </div>

    <!-- Help Section -->
    <div class="bg-blue-50 rounded-lg p-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-400"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">Update Guidelines</h3>
                <div class="mt-2 text-sm text-blue-700">
                    <ul class="list-disc space-y-1 pl-5">
                        <li>Changing the name will update the URL slug automatically</li>
                        <li>Deactivating a category will hide it from customers but keep all e-books</li>
                        <li>Categories with e-books cannot be deleted - move or delete e-books first</li>
                        <li>Changes are applied immediately after saving</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection