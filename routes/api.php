<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductReviewController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\SkinTypeController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\PayWayCallbackController;

/*
|--------------------------------------------------------------------------
| API Public Routes
|--------------------------------------------------------------------------
*/

// Authentication
Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
});

// Products
Route::controller(ProductController::class)->group(function () {
    Route::get('/products', 'index');
    Route::get('/products/{product}', 'show');
});

// Product Reviews (Public)
Route::get(
    '/products/{product}/reviews',
    [ProductReviewController::class, 'index']
);

// Categories
Route::get('/categories', [CategoryController::class, 'index']);

// Brands
Route::get('/brands', [BrandController::class, 'index']);

// Skin Types
Route::get('/skin-types', [SkinTypeController::class, 'index']);

/*
|--------------------------------------------------------------------------
| ABA PayWay Public Payment Status
|--------------------------------------------------------------------------
|
| This route must stay outside auth:sanctum because guest customers
| also need to check their payment status.
|
*/

Route::get(
    '/payway/orders/{orderNumber}/status',
    [PayWayCallbackController::class, 'status']
)->middleware('throttle:30,1')
    ->name('api.payway.status');


/*
|--------------------------------------------------------------------------
| API Protected Routes
|--------------------------------------------------------------------------
|
| All routes below require Sanctum authentication.
|
*/

Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::prefix('auth')->controller(AuthController::class)->group(function () {
        Route::post('/logout', 'logout');
        Route::get('/user', 'user');
    });

    // Customer Addresses
    Route::prefix('addresses')->controller(AddressController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/{id}', 'show');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');
        Route::patch('/{id}/default', 'setDefault');
    });

    // Shopping Cart
    Route::prefix('cart')->controller(CartController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('/items', 'store');
        Route::put('/items/{id}', 'update');
        Route::delete('/items/{id}', 'destroy');
        Route::delete('/clear', 'clear');
    });

    // Checkout
    Route::prefix('checkout')->controller(CheckoutController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
    });

    // Product Reviews (Authenticated)
    Route::post('/products/{product}/reviews',[ProductReviewController::class, 'store']);

    // Order Management
    Route::prefix('my-orders')->controller(OrderController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}', 'show');
        Route::patch('/{id}/cancel', 'cancel');
    });

    // Wishlist
    Route::prefix('wishlist')->controller(WishlistController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::delete('/', 'clear');
        Route::delete('/{id}', 'destroy');
    });

    Route::post('/coupons/validate', [CouponController::class, 'validateCoupon']);
    Route::get('/my-coupons', [CouponController::class, 'history']);

    // payment
    Route::get('/my-orders/{id}/payment',[PaymentController::class, 'show']);
    Route::post('/my-orders/{id}/payment',[PaymentController::class, 'store']);
    Route::get('/my-payments',[PaymentController::class, 'history']);
    Route::post('/my-orders/{id}/payment/verify',[PaymentController::class, 'verify']);

    // Notification
    Route::prefix('notifications')->controller(NotificationController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/unread', 'unread');
        Route::get('/unread-count', 'unreadCount');
        Route::patch('/read-all', 'markAllAsRead');
        Route::patch('/{id}/read', 'markAsRead');
        Route::delete('/{id}', 'destroy');
    });

});

    Route::prefix('coupons')->controller(CouponController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}', 'show');
    });
