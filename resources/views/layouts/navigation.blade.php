<nav x-data="{ open: false }" class="bg-white/90 backdrop-blur-xl border-b border-slate-200/60 sticky top-0 z-40 shadow-xl shadow-slate-200/30">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="group">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center transform group-hover:scale-105 transition-all duration-200 shadow-lg shadow-indigo-500/25">
                                <i class="fas fa-book-open text-white text-lg"></i>
                            </div>
                            <h1 class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">{{ config('app.name') }}</h1>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:ms-10 sm:flex">
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')" class="nav-link-enhanced">
                        <i class="fas fa-home mr-2"></i>{{ __('Home') }}
                    </x-nav-link>
                    <x-nav-link :href="route('ebooks.index')" :active="request()->routeIs('ebooks.*')" class="nav-link-enhanced">
                        <i class="fas fa-book mr-2"></i>{{ __('E-books') }}
                    </x-nav-link>
                    <x-nav-link :href="route('blog.index')" :active="request()->routeIs('blog.*')" class="nav-link-enhanced">
                        <i class="fas fa-blog mr-2"></i>{{ __('Blog') }}
                    </x-nav-link>
                    @auth
                        <x-nav-link :href="route('library.index')" :active="request()->routeIs('library.*')" class="nav-link-enhanced">
                            <i class="fas fa-library mr-2"></i>{{ __('My Library') }}
                        </x-nav-link>
                    @endauth
                </div>
            </div>

            <!-- Right Side: Cart and Settings -->
            <div class="hidden sm:flex sm:items-center sm:space-x-4">
                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="relative p-3 rounded-xl bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 text-slate-600 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 group border border-blue-200/50">
                    <i class="fas fa-shopping-cart text-lg group-hover:text-indigo-600 transition-colors"></i>
                    <span id="cart-count" class="absolute -top-2 -right-2 bg-gradient-to-r from-indigo-500 to-purple-600 text-white text-xs rounded-full h-6 w-6 flex items-center justify-center font-semibold shadow-lg">
                        @php
                            $cartCount = 0;
                            if (session('cart')) {
                                foreach (session('cart') as $item) {
                                    $cartCount += is_array($item) ? $item['quantity'] : $item;
                                }
                            }
                        @endphp
                        {{ $cartCount }}
                    </span>
                </a>
                @auth
                <!-- User Dropdown -->
                <x-dropdown align="right" width="64">
                    <x-slot name="trigger">
                        <button type="button" class="flex items-center space-x-3 px-4 py-2 rounded-xl bg-gradient-to-r from-slate-100 to-slate-200 hover:from-slate-200 hover:to-slate-300 text-slate-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105 border border-slate-300/50">
                            <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold text-sm shadow-md">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="hidden lg:block text-left">
                                <div class="font-semibold text-sm">{{ Auth::user()->name }}</div>
                                <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
                            </div>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-white/95 backdrop-blur-xl rounded-xl shadow-2xl border border-slate-200/60 overflow-hidden">
                            <div class="p-4 border-b border-slate-200 bg-gradient-to-r from-indigo-50 to-purple-50">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ Auth::user()->name }}</div>
                                        <div class="text-sm text-slate-500">{{ Auth::user()->email }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="py-2">
                                <x-dropdown-link :href="route('library.index')" class="flex items-center space-x-3 px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                    <i class="fas fa-library text-indigo-500"></i>
                                    <span>{{ __('My Library') }}</span>
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('profile.edit')" class="flex items-center space-x-3 px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                    <i class="fas fa-user-cog text-blue-500"></i>
                                    <span>{{ __('Profile Settings') }}</span>
                                </x-dropdown-link>
                                @if(Auth::user()->isAdmin())
                                    <x-dropdown-link :href="route('admin.dashboard')" class="flex items-center space-x-3 px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                        <i class="fas fa-cogs text-purple-500"></i>
                                        <span>{{ __('Admin Dashboard') }}</span>
                                    </x-dropdown-link>
                                @endif
                                <hr class="my-2 border-slate-200 dark:border-slate-700">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-center space-x-3 px-4 py-2 hover:bg-red-50 dark:hover:bg-red-900/20 text-red-600 dark:text-red-400 transition-colors">
                                        <i class="fas fa-sign-out-alt"></i>
                                        <span>{{ __('Log Out') }}</span>
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </div>
                    </x-slot>
                </x-dropdown>
                @else
                <!-- Guest Auth Buttons -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        {{ __('Log in') }}
                    </a>
                    <a href="{{ route('register') }}" class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/25 transform hover:scale-105 transition-all duration-200">
                        {{ __('Sign up') }}
                    </a>
                </div>
                @endauth
            </div>

            <!-- Mobile Menu -->
            <div class="flex items-center space-x-2 sm:hidden">
                <!-- Mobile Cart -->
                <a href="{{ route('cart.index') }}" class="relative p-2 rounded-xl bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 text-slate-600 transition-all duration-300 shadow-lg border border-blue-200/50">
                    <i class="fas fa-shopping-cart text-lg"></i>
                    <span id="cart-count-mobile" class="absolute -top-1 -right-1 bg-gradient-to-r from-indigo-500 to-purple-600 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center font-semibold">
                        {{ $cartCount }}
                    </span>
                </a>
                
                <!-- Hamburger -->
                <button @click="open = ! open" class="p-2 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-300 transition-all duration-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white/95 dark:bg-slate-800/95 backdrop-blur-md border-t border-slate-200 dark:border-slate-700">
        <div class="px-4 pt-4 pb-3 space-y-2">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')" class="flex items-center space-x-3 rounded-xl">
                <i class="fas fa-home text-indigo-500 w-5"></i>
                <span>{{ __('Home') }}</span>
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('ebooks.index')" :active="request()->routeIs('ebooks.*')" class="flex items-center space-x-3 rounded-xl">
                <i class="fas fa-book text-blue-500 w-5"></i>
                <span>{{ __('E-books') }}</span>
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('blog.index')" :active="request()->routeIs('blog.*')" class="flex items-center space-x-3 rounded-xl">
                <i class="fas fa-blog text-green-500 w-5"></i>
                <span>{{ __('Blog') }}</span>
            </x-responsive-nav-link>
            @auth
                <x-responsive-nav-link :href="route('library.index')" :active="request()->routeIs('library.*')" class="flex items-center space-x-3 rounded-xl">
                    <i class="fas fa-library text-purple-500 w-5"></i>
                    <span>{{ __('My Library') }}</span>
                </x-responsive-nav-link>
            @endauth
        </div>

        <!-- Responsive User Options -->
        @auth
        <div class="pt-4 pb-3 border-t border-slate-200 dark:border-slate-700">
            <div class="px-4 mb-3">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="font-medium text-base text-slate-800 dark:text-white">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-sm text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</div>
                    </div>
                </div>
            </div>

            <div class="px-4 space-y-2">
                <x-responsive-nav-link :href="route('profile.edit')" class="flex items-center space-x-3 rounded-xl">
                    <i class="fas fa-user-cog text-blue-500 w-5"></i>
                    <span>{{ __('Profile Settings') }}</span>
                </x-responsive-nav-link>
                @if(Auth::user()->isAdmin())
                    <x-responsive-nav-link :href="route('admin.dashboard')" class="flex items-center space-x-3 rounded-xl">
                        <i class="fas fa-cogs text-purple-500 w-5"></i>
                        <span>{{ __('Admin Dashboard') }}</span>
                    </x-responsive-nav-link>
                @endif
                
                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-center space-x-3 rounded-xl text-red-600 dark:text-red-400">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>{{ __('Log Out') }}</span>
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @else
        <div class="px-4 py-4 border-t border-slate-200 dark:border-slate-700 space-y-2">
            <a href="{{ route('login') }}" class="block w-full text-center px-4 py-3 text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all duration-200">
                {{ __('Log in') }}
            </a>
            <a href="{{ route('register') }}" class="block w-full text-center px-4 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg transform hover:scale-[0.98] transition-all duration-200">
                {{ __('Sign up') }}
            </a>
        </div>
        @endauth
    </div>
</nav>
