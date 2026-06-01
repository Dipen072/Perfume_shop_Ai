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
Route::get('/', fn() => view('website.index'));
Route::get('/shop', fn() => view('website.shop'));
Route::get('/product-details', fn() => view('website.product-details'));
Route::get('/cart', fn() => view('website.cart'));
Route::get('/checkout', fn() => view('website.checkout'));
Route::get('/order-success', fn() => view('website.order-success'));
Route::get('/categories', fn() => view('website.categories'));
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
