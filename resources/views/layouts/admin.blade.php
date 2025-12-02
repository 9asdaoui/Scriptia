<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="themeManager()" :class="isDark ? 'dark' : ''">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Admin Panel') - {{ config('app.name', 'E-book Store') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        
        <!-- Alpine.js -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
        * { transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease; }
        </style>
    </head>
    <body class="font-inter antialiased bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 min-h-screen transition-all duration-300">
        <div class="min-h-screen flex">
            <!-- Sidebar -->
            <div class="fixed inset-y-0 left-0 z-50 w-72 bg-white/90 dark:bg-slate-800/90 backdrop-blur-xl border-r border-slate-200/50 dark:border-slate-700/50 shadow-2xl shadow-slate-200/20 dark:shadow-slate-900/40 transform -translate-x-full lg:translate-x-0 lg:static lg:inset-0 transition-all duration-300 ease-in-out" id="sidebar">
                <!-- Sidebar Header -->
                <div class="flex items-center justify-between h-20 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-700 dark:to-purple-700">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-cogs text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-white">Admin Panel</h1>
                            <p class="text-xs text-white/80">{{ config('app.name') }}</p>
                        </div>
                    </div>
                    
                    <!-- Theme Toggle for Sidebar -->
                    <button @click="toggle()" class="p-2 rounded-lg bg-white/20 hover:bg-white/30 text-white transition-all duration-200">
                        <i :class="isDark ? 'fas fa-sun' : 'fas fa-moon'" class="text-sm"></i>
                    </button>
                </div>

                <!-- Sidebar Navigation -->
                <nav class="mt-6 px-4 space-y-2">
                    <div class="py-2">
                        <p class="text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold px-3">Main</p>
                    </div>
                    
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-white/20' : 'bg-indigo-100 dark:bg-indigo-900/30 group-hover:bg-indigo-200 dark:group-hover:bg-indigo-800/50' }} mr-3 transition-colors">
                            <i class="fas fa-tachometer-alt {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-indigo-600 dark:text-indigo-400' }}"></i>
                        </div>
                        Dashboard
                    </a>

                    <div class="py-2 mt-6">
                        <p class="text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold px-3">Content</p>
                    </div>

                    <!-- E-books -->
                    <a href="{{ route('admin.ebooks.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.ebooks.*') ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.ebooks.*') ? 'bg-white/20' : 'bg-blue-100 dark:bg-blue-900/30 group-hover:bg-blue-200 dark:group-hover:bg-blue-800/50' }} mr-3 transition-colors">
                            <i class="fas fa-book {{ request()->routeIs('admin.ebooks.*') ? 'text-white' : 'text-blue-600 dark:text-blue-400' }}"></i>
                        </div>
                        E-books
                    </a>

                    <!-- Categories -->
                    <a href="{{ route('admin.categories.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-white/20' : 'bg-green-100 dark:bg-green-900/30 group-hover:bg-green-200 dark:group-hover:bg-green-800/50' }} mr-3 transition-colors">
                            <i class="fas fa-tags {{ request()->routeIs('admin.categories.*') ? 'text-white' : 'text-green-600 dark:text-green-400' }}"></i>
                        </div>
                        Categories
                    </a>

                    <!-- Orders -->
                    <a href="{{ route('admin.orders.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.orders.*') ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-white/20' : 'bg-orange-100 dark:bg-orange-900/30 group-hover:bg-orange-200 dark:group-hover:bg-orange-800/50' }} mr-3 transition-colors">
                            <i class="fas fa-shopping-cart {{ request()->routeIs('admin.orders.*') ? 'text-white' : 'text-orange-600 dark:text-orange-400' }}"></i>
                        </div>
                        Orders
                    </a>

                    <!-- Users -->
                    <a href="{{ route('admin.users.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-white/20' : 'bg-purple-100 dark:bg-purple-900/30 group-hover:bg-purple-200 dark:group-hover:bg-purple-800/50' }} mr-3 transition-colors">
                            <i class="fas fa-users {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-purple-600 dark:text-purple-400' }}"></i>
                        </div>
                        Users
                    </a>

                    <!-- Blog Posts -->
                    <a href="{{ route('admin.blog.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.blog.*') ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.blog.*') ? 'bg-white/20' : 'bg-teal-100 dark:bg-teal-900/30 group-hover:bg-teal-200 dark:group-hover:bg-teal-800/50' }} mr-3 transition-colors">
                            <i class="fas fa-newspaper {{ request()->routeIs('admin.blog.*') ? 'text-white' : 'text-teal-600 dark:text-teal-400' }}"></i>
                        </div>
                        Blog Posts
                    </a>

                    <div class="py-2 mt-6">
                        <p class="text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold px-3">System</p>
                    </div>

                    <!-- Activity Logs -->
                    <a href="{{ route('admin.logs.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.logs.*') ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.logs.*') ? 'bg-white/20' : 'bg-red-100 dark:bg-red-900/30 group-hover:bg-red-200 dark:group-hover:bg-red-800/50' }} mr-3 transition-colors">
                            <i class="fas fa-clipboard-list {{ request()->routeIs('admin.logs.*') ? 'text-white' : 'text-red-600 dark:text-red-400' }}"></i>
                        </div>
                        Activity Logs
                        @php
                            $errorCount = \App\Models\ActivityLog::where('severity', 'error')->orWhere('severity', 'critical')->whereDate('created_at', today())->count();
                        @endphp
                        @if($errorCount > 0)
                            <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $errorCount }}</span>
                        @endif
                    </a>

                    <div class="py-2 mt-6">
                        <p class="text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold px-3">Account</p>
                    </div>

                    <!-- Back to Site -->
                    <a href="{{ route('home') }}" class="group flex items-center px-4 py-3 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 hover:text-indigo-600 dark:hover:text-indigo-400 rounded-xl transition-all duration-200">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700/30 group-hover:bg-indigo-100 dark:group-hover:bg-indigo-900/30 mr-3 transition-colors">
                            <i class="fas fa-globe text-slate-500 dark:text-slate-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400"></i>
                        </div>
                        Back to Site
                    </a>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit" class="group w-full flex items-center px-4 py-3 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-600 dark:hover:text-red-400 rounded-xl transition-all duration-200">
                            <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700/30 group-hover:bg-red-100 dark:group-hover:bg-red-900/30 mr-3 transition-colors">
                                <i class="fas fa-sign-out-alt text-slate-500 dark:text-slate-400 group-hover:text-red-600 dark:group-hover:text-red-400"></i>
                            </div>
                            Logout
                        </button>
                    </form>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="flex-1 lg:ml-0 min-h-screen">
                <!-- Top Navigation -->
                <div class="bg-white/80 dark:bg-slate-800/80 backdrop-blur-md shadow-lg shadow-slate-200/20 dark:shadow-slate-900/20 border-b border-slate-200/50 dark:border-slate-700/50 sticky top-0 z-30">
                    <div class="flex items-center justify-between px-6 py-5">
                        <!-- Mobile menu button -->
                        <button class="lg:hidden p-2 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-300 transition-all duration-200" onclick="toggleSidebar()">
                            <i class="fas fa-bars text-lg"></i>
                        </button>

                        <!-- Page Title -->
                        <div class="flex items-center space-x-4">
                            <h1 class="text-2xl font-bold text-gradient">
                                @yield('title', 'Admin Panel')
                            </h1>
                        </div>

                        <!-- User Info & Actions -->
                        <div class="flex items-center space-x-4">
                            <!-- Theme Toggle -->
                            <button @click="toggle()" class="p-2 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-300 transition-all duration-200 shadow-sm hover:shadow-md transform hover:scale-105">
                                <i :class="isDark ? 'fas fa-sun' : 'fas fa-moon'" class="text-lg"></i>
                            </button>
                            
                            <!-- User Avatar -->
                            <div class="flex items-center space-x-3">
                                <div class="text-right hidden sm:block">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Administrator</p>
                                </div>
                                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/25">
                                    <span class="text-sm font-bold text-white">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Area -->
                <main class="p-6 lg:p-8 space-y-6">
                    <!-- Flash Messages -->
                    @if (session('success'))
                        <div x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-2 scale-95" x-transition:enter-end="opacity-100 transform translate-y-0 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform translate-y-0 scale-100" x-transition:leave-end="opacity-0 transform translate-y-2 scale-95" class="card-enhanced mb-6 border-l-4 border-emerald-500 bg-gradient-to-r from-emerald-50 to-green-50 dark:from-emerald-900/20 dark:to-green-900/20 p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center">
                                        <i class="fas fa-check text-white text-sm"></i>
                                    </div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-semibold text-emerald-800 dark:text-emerald-200">{{ session('success') }}</p>
                                </div>
                                <button @click="show = false" class="ml-4 text-emerald-600 hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-emerald-200 transition-colors">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-2 scale-95" x-transition:enter-end="opacity-100 transform translate-y-0 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform translate-y-0 scale-100" x-transition:leave-end="opacity-0 transform translate-y-2 scale-95" class="card-enhanced mb-6 border-l-4 border-red-500 bg-gradient-to-r from-red-50 to-rose-50 dark:from-red-900/20 dark:to-rose-900/20 p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center">
                                        <i class="fas fa-exclamation text-white text-sm"></i>
                                    </div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-semibold text-red-800 dark:text-red-200">{{ session('error') }}</p>
                                </div>
                                <button @click="show = false" class="ml-4 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200 transition-colors">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-2 scale-95" x-transition:enter-end="opacity-100 transform translate-y-0 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform translate-y-0 scale-100" x-transition:leave-end="opacity-0 transform translate-y-2 scale-95" class="card-enhanced mb-6 border-l-4 border-amber-500 bg-gradient-to-r from-amber-50 to-yellow-50 dark:from-amber-900/20 dark:to-yellow-900/20 p-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-amber-500 rounded-full flex items-center justify-center">
                                        <i class="fas fa-exclamation-triangle text-white text-sm"></i>
                                    </div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h3 class="text-sm font-semibold text-amber-800 dark:text-amber-200 mb-2">Please fix the following errors:</h3>
                                    <div class="space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <div class="flex items-center space-x-2 text-sm text-amber-700 dark:text-amber-300">
                                                <i class="fas fa-circle text-xs"></i>
                                                <span>{{ $error }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <button @click="show = false" class="ml-4 text-amber-600 hover:text-amber-800 dark:text-amber-400 dark:hover:text-amber-200 transition-colors self-start">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>

        <!-- Mobile Sidebar Overlay -->
        <div class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 lg:hidden hidden" id="sidebar-overlay" onclick="toggleSidebar()"></div>

        <!-- Theme Manager Script -->
        <script>
            function themeManager() {
                return {
                    isDark: false,
                    init() {
                        // Check for saved theme preference or default to system preference
                        this.isDark = localStorage.getItem('theme') === 'dark' || 
                                     (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);
                        
                        // Listen for system theme changes
                        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                            if (!localStorage.getItem('theme')) {
                                this.isDark = e.matches;
                            }
                        });
                    },
                    toggle() {
                        this.isDark = !this.isDark;
                        localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
                    }
                }
            }
            
            function toggleSidebar() {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebar-overlay');
                
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            }
        </script>
    </body>
</html>