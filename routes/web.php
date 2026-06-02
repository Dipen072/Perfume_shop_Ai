<?php

use Illuminate\Support\Facades\Route;

// ─── Redirect old .html-style paths ──────────────────────────────────────────
Route::redirect('/index', '/');
Route::redirect('/index.html', '/');
Route::redirect('/shop.html', '/shop');
Route::redirect('/cart.html', '/cart');
Route::redirect('/checkout.html', '/checkout');
Route::redirect('/order-success.html', '/order-success');
Route::redirect('/categories.html', '/categories');
Route::redirect('/brands.html', '/brands');
Route::redirect('/arrivals.html', '/new-arrivals');
Route::redirect('/best-sellers.html', '/best-sellers');
Route::redirect('/blog.html', '/blog');
Route::redirect('/blog-details.html', '/blog-details');
Route::redirect('/about.html', '/about');
Route::redirect('/contact.html', '/contact');
Route::redirect('/faq.html', '/faq');
Route::redirect('/privacy-policy.html', '/privacy-policy');
Route::redirect('/login.html', '/login');
Route::redirect('/register.html', '/register');
Route::redirect('/forgot-password.html', '/forgot-password');
Route::redirect('/product-details.html', '/product-details');

// ─── Website Frontend Routes ──────────────────────────────────────────────────
Route::get('/', [App\Http\Controllers\WebsiteController::class, 'index'])->name('home');
Route::get('/shop', [App\Http\Controllers\WebsiteController::class, 'shop'])->name('shop');
Route::get('/product/{slug}', [App\Http\Controllers\WebsiteController::class, 'productDetails'])->name('product.details');
Route::get('/cart', fn() => view('website.cart'));
Route::get('/checkout', fn() => view('website.checkout'));
Route::get('/order-success', fn() => view('website.order-success'));
Route::get('/categories', [App\Http\Controllers\WebsiteController::class, 'categories'])->name('categories');
Route::get('/brands', fn() => view('website.brands'));
Route::get('/new-arrivals', fn() => view('website.arrivals'));
Route::get('/best-sellers', fn() => view('website.best-sellers'));
Route::get('/blog', fn() => view('website.blog'));
Route::get('/blog-details', fn() => view('website.blog-details'));
Route::get('/about', fn() => view('website.about'));
Route::get('/contact', fn() => view('website.contact'));
Route::get('/faq', fn() => view('website.faq'));
Route::get('/privacy-policy', fn() => view('website.privacy-policy'));
Route::get('/login', fn() => view('website.login'));
Route::get('/register', fn() => view('website.register'));
Route::get('/forgot-password', fn() => view('website.forgot-password'));

// ─── Admin Backend Routes ────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Guest Admin Route (Login)
    Route::get('/login', fn() => view('admin.login'))->name('login');

    // TODO: In the future, wrap the routes below in a middleware group like ->middleware(['auth', 'admin'])
    Route::get('/', fn() => redirect('/admin/dashboard'));
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');
    
    // CRUD Resources
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
    
    // Other Static Admin Views
    Route::get('/brands', fn() => view('admin.brands'))->name('brands');
    Route::get('/orders', fn() => view('admin.orders'))->name('orders');
    Route::get('/customers', fn() => view('admin.customers'))->name('customers');
    Route::get('/reviews', fn() => view('admin.reviews'))->name('reviews');
    Route::get('/coupons', fn() => view('admin.coupons'))->name('coupons');
    Route::get('/blog', fn() => view('admin.blog'))->name('blog');
    Route::get('/banners', fn() => view('admin.banners'))->name('banners');
    Route::get('/subscribers', fn() => view('admin.subscribers'))->name('subscribers');
    Route::get('/analytics', fn() => view('admin.analytics'))->name('analytics');
    Route::get('/users', fn() => view('admin.users'))->name('users');
    Route::get('/roles', fn() => view('admin.roles'))->name('roles');
    Route::get('/notifications', fn() => view('admin.notifications'))->name('notifications');
    Route::get('/settings', fn() => view('admin.settings'))->name('settings');
    Route::get('/profile', fn() => view('admin.profile'))->name('profile');
});

// Admin redirects
Route::redirect('/admin/dashboard.html', '/admin/dashboard');
Route::redirect('/admin/login.html', '/admin/login');
Route::redirect('/admin/products.html', '/admin/products');
Route::redirect('/admin/add-product.html', '/admin/add-product');
Route::redirect('/admin/edit-product.html', '/admin/edit-product');
Route::redirect('/admin/categories.html', '/admin/categories');
Route::redirect('/admin/brands.html', '/admin/brands');
Route::redirect('/admin/orders.html', '/admin/orders');
Route::redirect('/admin/customers.html', '/admin/customers');
Route::redirect('/admin/reviews.html', '/admin/reviews');
Route::redirect('/admin/coupons.html', '/admin/coupons');
Route::redirect('/admin/blog.html', '/admin/blog');
Route::redirect('/admin/banners.html', '/admin/banners');
Route::redirect('/admin/subscribers.html', '/admin/subscribers');
Route::redirect('/admin/analytics.html', '/admin/analytics');
Route::redirect('/admin/users.html', '/admin/users');
Route::redirect('/admin/roles.html', '/admin/roles');
Route::redirect('/admin/notifications.html', '/admin/notifications');
Route::redirect('/admin/settings.html', '/admin/settings');
Route::redirect('/admin/profile.html', '/admin/profile');

