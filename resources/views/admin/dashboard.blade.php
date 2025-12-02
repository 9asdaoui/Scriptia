@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="bg-white">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <!-- Header -->
        <div class="mx-auto max-w-2xl lg:max-w-none">
            <div class="text-center">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Dashboard Overview</h2>
                <p class="mt-4 text-lg leading-8 text-gray-600">Monitor your e-book store performance</p>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="mx-auto mt-16 grid max-w-2xl auto-rows-fr grid-cols-1 gap-8 sm:mt-20 lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <!-- Total Revenue -->
            <div class="relative isolate flex flex-col justify-end overflow-hidden rounded-2xl bg-gray-900 px-8 pb-8 pt-80 sm:pt-48 lg:pt-80">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1471&q=80" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover">
                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-gray-900 via-gray-900/40"></div>
                <div class="absolute inset-0 -z-10 rounded-2xl ring-1 ring-inset ring-gray-900/10"></div>

                <div class="flex flex-wrap items-center gap-y-1 overflow-hidden text-sm leading-6 text-gray-300">
                    <svg class="h-4 w-4 flex-none" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.236 4.53L8.53 10.96a.75.75 0 00-1.06 1.061l1.5 1.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                    Total Revenue
                </div>
                <h3 class="mt-3 text-lg font-semibold leading-6 text-white">
                    ${{ number_format($totalRevenue, 2) }}
                </h3>
            </div>

            <!-- Total Orders -->
            <div class="relative isolate flex flex-col justify-end overflow-hidden rounded-2xl bg-gray-900 px-8 pb-8 pt-80 sm:pt-48 lg:pt-80">
                <img src="https://images.unsplash.com/photo-1557804506-669a67965ba0?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1674&q=80" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover">
                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-gray-900 via-gray-900/40"></div>
                <div class="absolute inset-0 -z-10 rounded-2xl ring-1 ring-inset ring-gray-900/10"></div>

                <div class="flex flex-wrap items-center gap-y-1 overflow-hidden text-sm leading-6 text-gray-300">
                    <svg class="h-4 w-4 flex-none" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" />
                    </svg>
                    Total Orders
                </div>
                <h3 class="mt-3 text-lg font-semibold leading-6 text-white">
                    {{ number_format($totalOrders) }}
                </h3>
            </div>

            <!-- Total Users -->
            <div class="relative isolate flex flex-col justify-end overflow-hidden rounded-2xl bg-gray-900 px-8 pb-8 pt-80 sm:pt-48 lg:pt-80">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover">
                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-gray-900 via-gray-900/40"></div>
                <div class="absolute inset-0 -z-10 rounded-2xl ring-1 ring-inset ring-gray-900/10"></div>

                <div class="flex flex-wrap items-center gap-y-1 overflow-hidden text-sm leading-6 text-gray-300">
                    <svg class="h-4 w-4 flex-none" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zM6 8a2 2 0 11-4 0 2 2 0 014 0zM1.49 15.326a.78.78 0 01-.358-.442 3 3 0 014.308-3.516 6.484 6.484 0 00-1.905 3.959c-.023.222-.014.442.025.654a4.97 4.97 0 01-2.07-.655zM16.44 15.98a4.97 4.97 0 002.07-.654.78.78 0 00.357-.442 3 3 0 00-4.308-3.517 6.484 6.484 0 011.907 3.96 2.32 2.32 0 01-.026.654zM18 8a2 2 0 11-4 0 2 2 0 014 0zM5.304 16.19a.844.844 0 01-.277-.71 5 5 0 019.947 0 .843.843 0 01-.277.71A6.975 6.975 0 0110 18a6.974 6.974 0 01-4.696-1.81z" />
                    </svg>
                    Total Users
                </div>
                <h3 class="mt-3 text-lg font-semibold leading-6 text-white">
                    {{ number_format($totalUsers) }}
                </h3>
            </div>

            <!-- Total E-books -->
            <div class="relative isolate flex flex-col justify-end overflow-hidden rounded-2xl bg-gray-900 px-8 pb-8 pt-80 sm:pt-48 lg:pt-80">
                <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover">
                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-gray-900 via-gray-900/40"></div>
                <div class="absolute inset-0 -z-10 rounded-2xl ring-1 ring-inset ring-gray-900/10"></div>

                <div class="flex flex-wrap items-center gap-y-1 overflow-hidden text-sm leading-6 text-gray-300">
                    <svg class="h-4 w-4 flex-none" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M4.632 3.533A2 2 0 016.577 2h6.846a2 2 0 011.945 1.533l1.976 8.234A3.489 3.489 0 0016 11.5H4c-.476 0-.93.095-1.344.267l1.976-8.234z" />
                        <path fill-rule="evenodd" d="M4 13a2 2 0 100 4h12a2 2 0 100-4H4zm11.24 2a.75.75 0 01.75-.75H16a.75.75 0 01.75.75v.01a.75.75 0 01-.75.75h-.01a.75.75 0 01-.75-.75V15zm-2.25-.75a.75.75 0 00-.75.75v.01c0 .414.336.75.75.75H13a.75.75 0 00.75-.75V15a.75.75 0 00-.75-.75h-.01z" clip-rule="evenodd" />
                    </svg>
                    Total E-books
                </div>
                <h3 class="mt-3 text-lg font-semibold leading-6 text-white">
                    {{ number_format($totalEbooks) }}
                </h3>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="mx-auto mt-16 grid max-w-2xl grid-cols-1 gap-x-8 gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-2">
            <!-- Recent Orders -->
            <div>
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold leading-7 text-gray-900">Recent Orders</h3>
                    <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                        View all <span aria-hidden="true">→</span>
                    </a>
                </div>
                <div class="mt-6 flow-root">
                    <ul role="list" class="-my-5 divide-y divide-gray-200">
                        @forelse($recentOrders as $order)
                        <li class="py-4">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="h-8 w-8 rounded-full bg-indigo-500 flex items-center justify-center">
                                        <span class="text-sm font-medium leading-none text-white">${{ number_format($order->total_amount, 0) }}</span>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-gray-900">{{ $order->user->name }}</p>
                                    <p class="truncate text-sm text-gray-500">
                                        {{ $order->orderItems->count() }} item(s) • ${{ number_format($order->total_amount, 2) }}
                                    </p>
                                </div>
                                <div class="flex-shrink-0 text-sm text-gray-500">
                                    {{ $order->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </li>
                        @empty
                        <li class="py-4 text-sm text-gray-500 text-center">No recent orders</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <!-- Recent Users -->
            <div>
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold leading-7 text-gray-900">Recent Users</h3>
                    <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                        View all <span aria-hidden="true">→</span>
                    </a>
                </div>
                <div class="mt-6 flow-root">
                    <ul role="list" class="-my-5 divide-y divide-gray-200">
                        @forelse($recentUsers as $user)
                        <li class="py-4">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                                        <span class="text-sm font-medium leading-none text-gray-700">{{ substr($user->name, 0, 1) }}</span>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="truncate text-sm text-gray-500">{{ $user->email }}</p>
                                </div>
                                <div class="flex-shrink-0 text-sm text-gray-500">
                                    {{ $user->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </li>
                        @empty
                        <li class="py-4 text-sm text-gray-500 text-center">No recent users</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <!-- Top Selling E-books -->
        @if($topEbooks->count() > 0)
        <div class="mx-auto mt-16 max-w-2xl lg:max-w-none">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-semibold leading-7 text-gray-900">Top Selling E-books</h3>
                <a href="{{ route('admin.ebooks.index') }}" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                    View all <span aria-hidden="true">→</span>
                </a>
            </div>
            <div class="mt-6 grid grid-cols-1 gap-x-8 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($topEbooks as $ebook)
                <div class="group relative">
                    <div class="aspect-h-1 aspect-w-1 w-full overflow-hidden rounded-md bg-gray-200 lg:aspect-none group-hover:opacity-75 lg:h-80">
                        @if($ebook->cover_image)
                            <img src="{{ Storage::url($ebook->cover_image) }}" alt="{{ $ebook->title }}" class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                        @else
                            <div class="h-full w-full bg-gray-300 flex items-center justify-center">
                                <span class="text-gray-500">No Image</span>
                            </div>
                        @endif
                    </div>
                    <div class="mt-4 flex justify-between">
                        <div>
                            <h3 class="text-sm text-gray-700">
                                <a href="{{ route('admin.ebooks.show', $ebook) }}">
                                    <span aria-hidden="true" class="absolute inset-0"></span>
                                    {{ $ebook->title }}
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">{{ $ebook->author }}</p>
                            <p class="mt-1 text-sm text-green-600">{{ $ebook->sales_count ?? 0 }} sales</p>
                        </div>
                        <p class="text-sm font-medium text-gray-900">${{ number_format($ebook->price, 2) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection