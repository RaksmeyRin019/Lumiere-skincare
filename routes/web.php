<?php

use Illuminate\Support\Facades\Route;

// Models
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Banner;
use App\Models\SkinType;

// Controllers
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Storefront - Homepage
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $products = Product::query()
        ->where('is_active', true)
        ->with(['brand', 'category'])
        ->latest()
        ->take(8)
        ->get();

    $categories = Category::query()
        ->where('is_active', true)
        ->whereNull('parent_id')
        ->orderBy('name')
        ->take(6)
        ->get();

    $banners = Banner::query()
        ->where('is_active', true)
        ->where('placement', 'homepage')
        ->where(fn ($query) => $query
            ->whereNull('starts_at')
            ->orWhere('starts_at', '<=', now()))
        ->where(fn ($query) => $query
            ->whereNull('ends_at')
            ->orWhere('ends_at', '>=', now()))
        ->orderBy('sort_order')
        ->get();

    return view('storefront.home.index', compact(
        'products',
        'categories',
        'banners'
    ));
})->name('storefront.home');


/*
|--------------------------------------------------------------------------
| Storefront - Shop
|--------------------------------------------------------------------------
*/

Route::get('/shop', function () {
    $query = Product::query()
        ->where('is_active', true)
        ->with(['brand', 'category']);

    // Search products
    if (request()->filled('search')) {
        $search = request('search');

        $query->where('name', 'like', "%{$search}%");
    }

    // Filter by category
    if (request()->filled('category')) {
        $query->where('category_id', request('category'));
    }

    // Filter by brand
    if (request()->filled('brand')) {
        $query->where('brand_id', request('brand'));
    }

    // Sort products
    match (request('sort')) {
        'price_low' => $query->orderByRaw(
            'COALESCE(discount_price, price) ASC'
        ),

        'price_high' => $query->orderByRaw(
            'COALESCE(discount_price, price) DESC'
        ),

        'name' => $query->orderBy('name'),

        default => $query->latest(),
    };

    $products = $query->paginate(12)->withQueryString();

    $categories = Category::query()
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

    $brands = Brand::query()
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

    return view('storefront.shop.index', compact(
        'products',
        'categories',
        'brands'
    ));
})->name('storefront.shop');


/*
|--------------------------------------------------------------------------
| Storefront - Product Details
|--------------------------------------------------------------------------
*/

Route::get('/products/{product}', function (Product $product) {
    abort_unless($product->is_active, 404);

    $product->load([
        'brand',
        'category',
        'images' => fn ($query) => $query
            ->orderByDesc('is_primary')
            ->orderBy('sort_order'),
        'skinTypes',
        'ingredients',
    ]);

    // Approved review statistics
    $averageRating = $product->reviews()
        ->where('status', 'approved')
        ->avg('rating') ?? 0;

    $reviewCount = $product->reviews()
        ->where('status', 'approved')
        ->count();

    // Approved reviews
    $reviews = $product->reviews()
        ->where('status', 'approved')
        ->with('user')
        ->latest()
        ->paginate(5);

    // Current customer's review
    $customerReview = auth()->check()
        ? \App\Models\Review::query()
            ->where('product_id', $product->id)
            ->where('user_id', auth()->id())
            ->first()
        : null;

    // Check customer's wishlist
    $isWishlisted = auth()->check()
        && \App\Models\WishlistItem::query()
            ->where('product_id', $product->id)
            ->whereHas('wishlist', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->exists();

    // Related products
    $relatedProducts = Product::query()
        ->where('is_active', true)
        ->where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->with(['brand', 'category'])
        ->latest()
        ->take(4)
        ->get();

    return view('storefront.products.show', compact(
        'product',
        'relatedProducts',
        'reviews',
        'averageRating',
        'reviewCount',
        'customerReview',
        'isWishlisted'
    ));
})->name('storefront.product');


/*
|--------------------------------------------------------------------------
| Storefront - Cart
|--------------------------------------------------------------------------
*/

Route::get('/cart', [CartController::class, 'index'])
    ->name('storefront.cart');

Route::post('/cart/{product}', [CartController::class, 'store'])
    ->name('storefront.cart.store');

Route::patch('/cart/items/{cartItem}', [CartController::class, 'update'])
    ->name('storefront.cart.update');

Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy'])
    ->name('storefront.cart.destroy');


/*
|--------------------------------------------------------------------------
| Storefront - Checkout
|--------------------------------------------------------------------------
*/

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('storefront.checkout');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('storefront.checkout.store');

Route::get('/order-success/{orderNumber}', [
    CheckoutController::class,
    'success',
])->name('storefront.order-success');

// Preview only
Route::get('/order-success', function () {
    return view('storefront.order-success');
})->name('storefront.order-success.preview');


/*
|--------------------------------------------------------------------------
| Storefront - Collections
|--------------------------------------------------------------------------
*/

Route::get('/collections', function () {
    $collections = Category::query()
        ->whereNull('parent_id')
        ->where('is_active', true)
        ->withCount([
            'products' => function ($query) {
                $query->where('is_active', true);
            },
        ])
        ->with([
            'children' => function ($query) {
                $query->where('is_active', true)
                    ->withCount([
                        'products' => function ($query) {
                            $query->where('is_active', true);
                        },
                    ]);
            },
        ])
        ->latest()
        ->get();

    return view('storefront.collections.index', compact('collections'));
})->name('storefront.collections');


/*
|--------------------------------------------------------------------------
| Storefront - Skin Concerns
|--------------------------------------------------------------------------
*/

Route::get('/skin-concerns', function () {
    $skinConcerns = SkinType::query()
        ->where('is_active', true)
        ->withCount([
            'products' => function ($query) {
                $query->where('is_active', true);
            },
        ])
        ->latest()
        ->get();

    return view('storefront.skin-concerns.index', compact('skinConcerns'));
})->name('storefront.skin-concerns');


/*
|--------------------------------------------------------------------------
| Storefront - About Us
|--------------------------------------------------------------------------
*/

Route::view('/about-us', 'storefront.about.index')
    ->name('storefront.about');


/*
|--------------------------------------------------------------------------
| Customer Account - Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Account Overview
    |--------------------------------------------------------------------------
    */

    Route::get('/account', function () {
        return view('storefront.account.index');
    })->name('storefront.account');


    /*
    |--------------------------------------------------------------------------
    | Customer Orders
    |--------------------------------------------------------------------------
    */

    Route::get('/my-orders', [OrderController::class, 'index'])
        ->name('storefront.orders');

    Route::get('/my-orders/{order}', [OrderController::class, 'show'])
        ->name('storefront.orders.show');


    /*
    |--------------------------------------------------------------------------
    | Address Book
    |--------------------------------------------------------------------------
    */

    Route::get('/my-addresses', [AddressController::class, 'index'])
        ->name('storefront.addresses');

    Route::post('/my-addresses', [AddressController::class, 'store'])
        ->name('storefront.addresses.store');

    Route::put('/my-addresses/{address}', [AddressController::class, 'update'])
        ->name('storefront.addresses.update');

    Route::delete('/my-addresses/{address}', [AddressController::class, 'destroy'])
        ->name('storefront.addresses.destroy');

    Route::patch('/my-addresses/{address}/default', [
        AddressController::class,
        'setDefault',
    ])->name('storefront.addresses.default');


    /*
    |--------------------------------------------------------------------------
    | Wishlist
    |--------------------------------------------------------------------------
    */

    Route::get('/my-wishlist', [WishlistController::class, 'index'])
        ->name('storefront.wishlist');

    Route::post('/my-wishlist/{product}', [WishlistController::class, 'store'])
        ->name('storefront.wishlist.store');

    Route::delete('/my-wishlist/items/{wishlistItem}', [
        WishlistController::class,
        'destroy',
    ])->name('storefront.wishlist.destroy');


    /*
    |--------------------------------------------------------------------------
    | Product Reviews
    |--------------------------------------------------------------------------
    */

    Route::post('/products/{product}/reviews', [
        ReviewController::class,
        'store',
    ])->name('storefront.reviews.store');


    /*
    |--------------------------------------------------------------------------
    | Customer Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
