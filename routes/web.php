<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\Accounting\ReportController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\OutletController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CustomerAccountController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\WishlistController;
use Illuminate\Support\Facades\Route;

// frontend routes
Route::get('/', [FrontendController::class, 'index'])->name('frontend.home');
Route::get('/home-featured-products', [FrontendController::class, 'featuredProducts'])->name('frontend.home.featured');
Route::get('/shop', [FrontendController::class, 'shop'])->name('frontend.shop');
Route::get('/shop-data', [FrontendController::class, 'shopData'])->name('frontend.shop.data');
Route::get('/search-suggestions', [FrontendController::class, 'searchSuggestions'])->name('frontend.search.suggestions');
Route::get('/home-products-data', [FrontendController::class, 'homeProductsData'])->name('frontend.home.products.data');
Route::get('/details/{slug}', [FrontendController::class, 'details'])->name('frontend.details');
Route::get('/checkout', [FrontendController::class, 'checkout'])->name('frontend.checkout');
Route::get('/about', [FrontendController::class, 'about'])->name('frontend.about');
Route::get('/contact', [FrontendController::class, 'contact'])->name('frontend.contact');
Route::get('/outlets', [FrontendController::class, 'outlets'])->name('frontend.outlets');
Route::get('/customer-account', [FrontendController::class, 'account'])->name('frontend.customer.account');
Route::get('/customer-condition', [FrontendController::class, 'conditions'])->name('frontend.conditions');
Route::get('/wishlist', [FrontendController::class, 'wishlist'])->name('frontend.wishlist');
Route::post('/wishlist', [WishlistController::class, 'store'])->name('frontend.wishlist.store');
Route::post('/wishlist/remove', [WishlistController::class, 'destroy'])->name('frontend.wishlist.remove');

Route::get('/cart', [CartController::class, 'indexFiltered'])->name('frontend.cart.index');
Route::get('/add-to-cart', [CartController::class, 'store'])->name('frontend.add.to.cart');
Route::get('/remove-from-cart', [CartController::class, 'destroy'])->name('frontend.cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('frontend.cart.update');

Route::prefix('customer')->group(function () {
    Route::post('/auth-login', [AuthController::class, 'customerLogin'])->name('frontend.customer.check.login');
    Route::post('/registration', [AuthController::class, 'customerRegistration'])->name('frontend.customer.register');
    Route::post('/account-update', [CustomerAccountController::class, 'update'])->name('frontend.customer.account.update');
    Route::get('/logout', [AuthController::class, 'customerLogout'])->name('frontend.customer.logout');
});

Route::post('/order', [OrderController::class, 'orderSubmit'])->name('frontend.order.store');

Route::prefix('admin')->middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/check-login', [AuthController::class, 'checkLogin'])->name('auth.check.login');
});

Route::prefix('/admin')->middleware('auth')->group(function () {
    Route::get('/notifications', [\App\Http\Controllers\Backend\NotificationController::class, 'index'])->name('backend.notifications.index');
    Route::post('/notifications/read-all', [\App\Http\Controllers\Backend\NotificationController::class, 'markAllRead'])->name('backend.notifications.read-all');
    Route::post('/notifications/order/{orderId}/read', [\App\Http\Controllers\Backend\NotificationController::class, 'markOrderRead'])->name('backend.notifications.order-read');

    //dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('backend.dashboard');

    //users route
    Route::prefix('user')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('backend.users.index');
        Route::post('/filtered', [UserController::class, 'indexFiltered'])->name('backend.user.filtered');
        Route::post('/store', [UserController::class, 'store'])->name('backend.user.store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('backend.user.edit');
        Route::post('/{id}/update', [UserController::class, 'update'])->name('backend.user.update');
        Route::get('/{id}/delete', [UserController::class, 'destroy'])->name('backend.user.delete');
    });

    //auth logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');

    // Reports Group
    Route::prefix('reports')->group(function () {
        Route::get('/profit-loss', [ReportController::class, 'profitLoss'])->name('backend.reports.profit_loss');
        Route::get('/product-wise', [ReportController::class, 'productWise'])->name('backend.reports.product_wise');
        Route::get('/stock', [ReportController::class, 'stock'])->name('backend.reports.stock');
    });

    Route::resource('outlets', OutletController::class)->except(['show'])->names('backend.outlets');

    include 'web_includes/sale.php';
    include 'web_includes/order.php';
    include 'web_includes/purchase.php';
    include 'web_includes/product.php';
    include 'web_includes/accounting.php';
    include 'web_includes/setting.php';
});

include 'web_includes/deploy_hook.php';
