@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit User</h1>
            <p class="mt-2 text-sm text-gray-700">Update user account information</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Users
            </a>
        </div>
    </div>

    <!-- User Info Card -->
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
            <div class="h-12 w-12 bg-gray-300 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-gray-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h2>
                <p class="text-sm text-gray-600">{{ $user->email }}</p>
                <div class="flex items-center mt-1 space-x-3">
                    @if($user->is_admin)
                        <span class="inline-flex items-center rounded-full bg-purple-100 px-2.5 py-0.5 text-xs font-medium text-purple-800">
                            <i class="fas fa-crown mr-1"></i>
                            Administrator
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800">
                            <i class="fas fa-user mr-1"></i>
                            Regular User
                        </span>
                    @endif
                    
                    @if($user->email_verified_at)
                        <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>
                            Verified
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            Unverified
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white shadow rounded-lg">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="p-6">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Basic Information -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name', $user->name) }}"
                               placeholder="Enter full name"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('name') border-red-300 @enderror"
                               required>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               value="{{ old('email', $user->email) }}"
                               placeholder="Enter email address"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('email') border-red-300 @enderror"
                               required>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Password Section -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Change Password</h3>
                    <p class="text-sm text-gray-600 mb-4">Leave blank to keep current password</p>
                    
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                New Password
                            </label>
                            <input type="password" 
                                   name="password" 
                                   id="password" 
                                   placeholder="Enter new password"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('password') border-red-300 @enderror">
                            @error('password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-sm text-gray-500">Minimum 8 characters required.</p>
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                                Confirm New Password
                            </label>
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="password_confirmation" 
                                   placeholder="Confirm new password"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                    </div>
                </div>

                <!-- Permissions and Status -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900">Permissions & Status</h3>
                    
                    <!-- Admin Role -->
                    <div class="flex items-center">
                        <div class="flex h-6 items-center">
                            <input type="checkbox" 
                                   name="is_admin" 
                                   id="is_admin" 
                                   value="1"
                                   {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                        </div>
                        <div class="ml-3">
                            <label for="is_admin" class="block text-sm font-medium text-gray-700">
                                Administrator
                            </label>
                            <p class="text-sm text-gray-500">
                                Grant full administrative privileges to this user.
                            </p>
                        </div>
                    </div>

                    <!-- Email Verified -->
                    <div class="flex items-center">
                        <div class="flex h-6 items-center">
                            <input type="checkbox" 
                                   name="email_verified" 
                                   id="email_verified" 
                                   value="1"
                                   {{ old('email_verified', $user->email_verified_at ? true : false) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                        </div>
                        <div class="ml-3">
                            <label for="email_verified" class="block text-sm font-medium text-gray-700">
                                Email Verified
                            </label>
                            <p class="text-sm text-gray-500">
                                Mark the email address as verified.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-8 flex justify-between">
                <div class="flex space-x-3">
                    <a href="{{ route('admin.users.show', $user) }}" 
                       class="inline-flex items-center rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500">
                        <i class="fas fa-eye mr-2"></i>
                        View Details
                    </a>
                </div>
                
                <div class="flex space-x-3">
                    <a href="{{ route('admin.users.index') }}" 
                       class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                        <i class="fas fa-save mr-2"></i>
                        Update User
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Account Actions -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Account Actions</h3>
        <div class="flex flex-wrap gap-3">
            @if(!$user->email_verified_at)
                <form method="POST" action="{{ route('admin.users.verify-email', $user) }}" class="inline">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
                        <i class="fas fa-check-circle mr-2"></i>
                        Verify Email
                    </button>
                </form>
            @endif
            
            @if(!$user->is_admin && auth()->id() !== $user->id)
                <form method="POST" action="{{ route('admin.users.toggle-admin', $user) }}" class="inline">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center rounded-md bg-purple-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-500"
                            onclick="return confirm('Are you sure you want to make this user an administrator?')">
                        <i class="fas fa-crown mr-2"></i>
                        Make Admin
                    </button>
                </form>
            @elseif($user->is_admin && auth()->id() !== $user->id)
                <form method="POST" action="{{ route('admin.users.toggle-admin', $user) }}" class="inline">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center rounded-md bg-orange-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange-500"
                            onclick="return confirm('Are you sure you want to remove admin privileges from this user?')">
                        <i class="fas fa-user-minus mr-2"></i>
                        Remove Admin
                    </button>
                </form>
            @endif
            
            @if(auth()->id() !== $user->id)
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500"
                            onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                        <i class="fas fa-trash mr-2"></i>
                        Delete User
                    </button>
                </form>
            @endif
        </div>
        
        @if(auth()->id() === $user->id)
            <div class="mt-4 rounded-md bg-yellow-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">Note</h3>
                        <p class="mt-2 text-sm text-yellow-700">
                            You cannot delete your own account or remove your admin privileges from this interface.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection