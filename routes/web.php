<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\EbookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ebooks', [EbookController::class, 'index'])->name('ebooks.index');
Route::get('/ebooks/{ebook:slug}', [EbookController::class, 'show'])->name('ebooks.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

// Cart routes (guests can add to cart but must login to checkout)
Route::post('/cart/add/{ebook}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::patch('/cart/{ebook}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{ebook}', [CartController::class, 'remove'])->name('cart.remove');

// Authentication required routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('library.index');
    })->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Customer library and downloads
    Route::get('/library', [LibraryController::class, 'index'])->name('library.index');
    Route::get('/download/{download:download_token}', [DownloadController::class, 'download'])->name('download.file');
    
    // Checkout process
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/stripe', [CheckoutController::class, 'processStripe'])->name('checkout.stripe');
    Route::post('/checkout/paypal', [CheckoutController::class, 'processPayPal'])->name('checkout.paypal');
    Route::get('/checkout/paypal/success', [CheckoutController::class, 'paypalSuccess'])->name('checkout.paypal.success');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('categories', Admin\CategoryController::class);
    Route::resource('ebooks', Admin\EbookController::class);
    
    // Order management routes
    Route::resource('orders', Admin\OrderController::class)->only(['index', 'show', 'edit', 'update']);
    Route::put('orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('orders/{order}/downloads', [Admin\OrderController::class, 'generateDownloads'])->name('orders.generate-downloads');
    Route::get('orders/export/csv', [Admin\OrderController::class, 'exportCsv'])->name('orders.export.csv');
    
    // User management routes
    Route::resource('users', Admin\UserController::class);
    Route::post('users/{user}/toggle-admin', [Admin\UserController::class, 'toggleAdmin'])->name('users.toggle-admin');
    Route::post('users/{user}/verify-email', [Admin\UserController::class, 'verifyEmail'])->name('users.verify-email');
    
    // Blog management routes
    Route::resource('blog', Admin\AdminBlogController::class);
    Route::patch('blog/{blog}/toggle-publish', [Admin\AdminBlogController::class, 'togglePublish'])->name('blog.toggle-publish');
    Route::post('blog/bulk-action', [Admin\AdminBlogController::class, 'bulkAction'])->name('blog.bulk-action');
    Route::get('blog/export/csv', [Admin\AdminBlogController::class, 'export'])->name('blog.export');
    
    // Activity logs management routes
    Route::get('logs', [Admin\LogController::class, 'index'])->name('logs.index');
    Route::get('logs/analytics', [Admin\LogController::class, 'analytics'])->name('logs.analytics');
    Route::get('logs/{log}', [Admin\LogController::class, 'show'])->name('logs.show');
    Route::post('logs/clear', [Admin\LogController::class, 'clear'])->name('logs.clear');
});

require __DIR__.'/auth.php';
