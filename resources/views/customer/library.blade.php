<x-app-layout>
    <x-slot name="title">My Library</x-slot>

    <div class="py-8 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8 text-center">
                <h1 data-aos="fade-up" class="text-4xl font-black text-gradient mb-4">My Personal Library</h1>
                <p data-aos="fade-up" data-aos-delay="200" class="text-xl text-slate-600 max-w-2xl mx-auto">Your collection of purchased e-books and reading history</p>
            </div>

            @if($downloads->count() > 0)
                <div data-aos="fade-up" data-aos-delay="400" class="card-enhanced rounded-2xl overflow-hidden">
                    <div class="p-6 border-b border-slate-200 bg-gradient-to-r from-indigo-50 to-purple-50">
                        <h2 class="text-xl font-bold text-slate-900 flex items-center">
                            <i class="fas fa-book-reader mr-3 text-indigo-600"></i>
                            Your Digital Collection
                        </h2>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @foreach($downloads as $download)
                            <div class="p-6 flex items-center space-x-4">
                                <!-- Book Cover -->
                                <div class="flex-shrink-0">
                                    @if($download->ebook->cover_image)
                                        <img src="{{ Storage::url($download->ebook->cover_image) }}" 
                                             alt="{{ $download->ebook->title }}" 
                                             class="w-16 h-22 object-cover rounded">
                                    @else
                                        <div class="w-16 h-22 bg-gradient-to-br from-indigo-500 to-purple-600 rounded flex items-center justify-center">
                                            <i class="fas fa-book text-white text-lg"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Book Details -->
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $download->ebook->title }}</h3>
                                    <p class="text-sm text-gray-600 mb-2">by {{ $download->ebook->author }}</p>
                                    <p class="text-sm text-gray-500">{{ $download->ebook->category->name }}</p>
                                    <p class="text-xs text-gray-400 mt-1">Purchased: {{ $download->created_at->format('M d, Y') }}</p>
                                </div>

                                <!-- Download Info -->
                                <div class="text-right">
                                    <div class="mb-2">
                                        <span class="text-sm text-gray-600">Downloads: </span>
                                        <span class="font-semibold">{{ $download->downloads_count }}/{{ $download->max_downloads }}</span>
                                    </div>
                                    @if($download->expires_at)
                                        <div class="mb-2">
                                            <span class="text-sm text-gray-600">Expires: </span>
                                            <span class="text-sm {{ $download->expires_at->isPast() ? 'text-red-600' : 'text-gray-900' }}">
                                                {{ $download->expires_at->format('M d, Y') }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Action Button -->
                                <div class="flex-shrink-0">
                                    @if($download->canDownload())
                                        <a href="{{ route('download.file', $download->download_token) }}" 
                                           class="bg-indigo-600 text-white px-4 py-2 rounded font-medium hover:bg-indigo-700 transition">
                                            <i class="fas fa-download mr-2"></i>Download
                                        </a>
                                    @else
                                        <span class="bg-gray-300 text-gray-600 px-4 py-2 rounded font-medium cursor-not-allowed">
                                            <i class="fas fa-times mr-2"></i>Expired
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $downloads->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <i class="fas fa-book-open text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No books in your library yet</h3>
                    <p class="text-gray-600 mb-6">Start building your digital library by purchasing your first e-book.</p>
                    <a href="{{ route('ebooks.index') }}" 
                       class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                        Browse E-books
                    </a>
                </div>
            @endif

            <!-- Help Section -->
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-blue-900 mb-3">
                    <i class="fas fa-info-circle mr-2"></i>Download Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-800">
                    <div>
                        <p class="font-medium mb-1">Download Limits</p>
                        <p>Each e-book can be downloaded up to {{ config('app.max_downloads', 5) }} times within the expiration period.</p>
                    </div>
                    <div>
                        <p class="font-medium mb-1">File Formats</p>
                        <p>All e-books are provided in PDF format for universal compatibility.</p>
                    </div>
                    <div>
                        <p class="font-medium mb-1">Expiration</p>
                        <p>Download links expire {{ config('app.download_expires_days', 365) }} days after purchase for security.</p>
                    </div>
                    <div>
                        <p class="font-medium mb-1">Need Help?</p>
                        <p>Contact our support team if you're having trouble accessing your books.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>