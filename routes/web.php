<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\ContentAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuAdminController;
use App\Http\Controllers\Admin\OperationsAdminController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// ==========================================================
// Customer Routes
// ==========================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/reviews', [HomeController::class, 'storeReview'])->middleware('throttle:forms')->name('reviews.store');

Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/locations', [HomeController::class, 'locations'])->name('locations');
Route::get('/blogs', [HomeController::class, 'blogs'])->name('blogs');
Route::get('/blog/{slug?}', [HomeController::class, 'blog'])->name('blog');
Route::get('/credits', [HomeController::class, 'credits'])->name('credits');

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/handle', [CartController::class, 'handle'])->middleware('throttle:cart')->name('cart.handle');

Route::match(['get', 'post'], '/track-order', [OrderController::class, 'track'])->name('track-order');

Route::get('/reservation', [InquiryController::class, 'reservation'])->name('reservation');
Route::post('/reservation', [InquiryController::class, 'storeReservation'])->middleware('throttle:forms')->name('reservation.store');
Route::get('/catering', [InquiryController::class, 'catering'])->name('catering');
Route::post('/catering', [InquiryController::class, 'storeCatering'])->middleware('throttle:forms')->name('catering.store');
Route::get('/contact', [InquiryController::class, 'contact'])->name('contact');
Route::post('/contact', [InquiryController::class, 'storeContact'])->middleware('throttle:forms')->name('contact.store');

// Customer Auth & Account
Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'login'])->middleware('throttle:login')->name('login.post');
Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [CustomerAuthController::class, 'register'])->middleware('throttle:login')->name('register.post');
Route::get('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

Route::middleware('customer.auth')->group(function () {
    Route::get('/profile', [CustomerAuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [CustomerAuthController::class, 'updateProfile'])->name('profile.update');
    Route::get('/order', [OrderController::class, 'create'])->name('order.create');
    Route::post('/order', [OrderController::class, 'store'])->middleware('throttle:forms')->name('order.store');
});

// ==========================================================
// Admin Routes
// ==========================================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route(session()->has('admin_id') ? 'admin.dashboard' : 'admin.login'));
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:login')->name('login.post');
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/orders', [OrderAdminController::class, 'index'])->name('orders');
        Route::post('/orders', [OrderAdminController::class, 'update'])->name('orders.update');
        Route::get('/orders/{id}', [OrderAdminController::class, 'show'])->whereNumber('id')->name('orders.show');
        Route::post('/orders/{id}', [OrderAdminController::class, 'updateSingle'])->whereNumber('id')->name('orders.updateSingle');

        Route::get('/menu', [MenuAdminController::class, 'index'])->name('menu');
        Route::post('/menu', [MenuAdminController::class, 'handle'])->name('menu.handle');
        Route::get('/categories', [MenuAdminController::class, 'categories'])->name('categories');
        Route::post('/categories', [MenuAdminController::class, 'handleCategories'])->name('categories.handle');

        Route::get('/gallery', [ContentAdminController::class, 'gallery'])->name('gallery');
        Route::post('/gallery', [ContentAdminController::class, 'handleGallery'])->name('gallery.handle');
        Route::get('/blogs', [ContentAdminController::class, 'blogs'])->name('blogs');
        Route::post('/blogs', [ContentAdminController::class, 'handleBlogs'])->name('blogs.handle');
        Route::middleware('admin.auth:super_admin')->group(function () {
            Route::get('/branches', [ContentAdminController::class, 'branches'])->name('branches');
            Route::post('/branches', [ContentAdminController::class, 'handleBranches'])->name('branches.handle');
            Route::get('/customers', [OperationsAdminController::class, 'customers'])->name('customers');
        });
        Route::get('/reviews', [ContentAdminController::class, 'reviews'])->name('reviews');
        Route::post('/reviews', [ContentAdminController::class, 'handleReviews'])->name('reviews.handle');
        Route::get('/messages', [ContentAdminController::class, 'messages'])->name('messages');
        Route::post('/messages', [ContentAdminController::class, 'handleMessages'])->name('messages.handle');

        Route::get('/reservations', [OperationsAdminController::class, 'reservations'])->name('reservations');
        Route::post('/reservations', [OperationsAdminController::class, 'handleReservations'])->name('reservations.handle');
        Route::get('/catering', [OperationsAdminController::class, 'catering'])->name('catering');
        Route::post('/catering', [OperationsAdminController::class, 'handleCatering'])->name('catering.handle');
        Route::get('/settings', [OperationsAdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [OperationsAdminController::class, 'handleSettings'])->name('settings.handle');
    });
});

// Legacy .php URL redirects for backwards compatibility
Route::get('/index.php', fn () => redirect()->route('home'));
Route::get('/menu.php', fn () => redirect()->route('menu'));
Route::get('/about.php', fn () => redirect()->route('about'));
Route::get('/catering.php', fn () => redirect()->route('catering'));
Route::get('/gallery.php', fn () => redirect()->route('gallery'));
Route::get('/locations.php', fn () => redirect()->route('locations'));
Route::get('/blogs.php', fn () => redirect()->route('blogs'));
Route::get('/blog.php', fn () => redirect()->route('blog', request()->query('slug')));
Route::get('/contact.php', fn () => redirect()->route('contact'));
Route::get('/cart.php', fn () => redirect()->route('cart'));
Route::get('/order.php', fn () => redirect()->route('order.create'));
Route::get('/track-order.php', fn () => redirect()->route('track-order', request()->query()));
Route::get('/login.php', fn () => redirect()->route('login'));
Route::get('/register.php', fn () => redirect()->route('register'));
Route::get('/logout.php', fn () => redirect()->route('logout'));
Route::get('/profile.php', fn () => redirect()->route('profile'));
Route::get('/reservation.php', fn () => redirect()->route('reservation'));
Route::get('/credits.php', fn () => redirect()->route('credits'));
Route::get('/admin/dashboard.php', fn () => redirect()->route('admin.dashboard'));
Route::get('/admin/login.php', fn () => redirect()->route('admin.login'));
Route::get('/admin/orders.php', fn () => redirect()->route('admin.orders', request()->query()));
Route::get('/admin/order-view.php', fn () => redirect()->route('admin.orders.show', ['id' => (int) request()->query('id', 0)]));
