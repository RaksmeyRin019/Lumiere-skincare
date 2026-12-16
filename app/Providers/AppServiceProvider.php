<?php

namespace App\Providers;

use App\Interfaces\AddressRepositoryInterface;
use App\Interfaces\CartRepositoryInterface;
use App\Interfaces\CheckoutRepositoryInterface;
use App\Interfaces\CouponRepositoryInterface;
use App\Interfaces\NotificationRepositoryInterface;
use App\Interfaces\OrderRepositoryInterface;
use App\Interfaces\PaymentRepositoryInterface;
use App\Interfaces\ProductRepositoryInterface;
use App\Interfaces\WishlistRepositoryInterface;
use App\Models\Order;
use App\Observers\OrderObserver;
use App\Repositories\AddressRepository;
use App\Repositories\CartRepository;
use App\Repositories\CheckoutRepository;
use App\Repositories\CouponRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\OrderRepository;
use App\Repositories\PaymentRepository;
use App\Repositories\ProductRepository;
use App\Repositories\WishlistRepository;
use App\Services\AddressService;
use App\Services\AddressServiceInterface;
use App\Services\CartService;
use App\Services\CartServiceInterface;
use App\Services\CheckoutService;
use App\Services\CheckoutServiceInterface;
use App\Services\CouponService;
use App\Services\CouponServiceInterface;
use App\Services\NotificationService;
use App\Services\NotificationServiceInterface;
use App\Services\OrderService;
use App\Services\OrderServiceInterface;
use App\Services\PaymentService;
use App\Services\PaymentServiceInterface;
use App\Services\WishlistService;
use App\Services\WishlistServiceInterface;
use App\View\Composers\StorefrontComposer;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );

        $this->app->bind(
            AddressRepositoryInterface::class,
            AddressRepository::class
        );

        $this->app->bind(
            AddressServiceInterface::class,
            AddressService::class
        );

        $this->app->bind(
            CartRepositoryInterface::class,
            CartRepository::class
        );

        $this->app->bind(
            CartServiceInterface::class,
            CartService::class
        );

        $this->app->bind(
            CheckoutRepositoryInterface::class,
            CheckoutRepository::class
        );

        $this->app->bind(
            CheckoutServiceInterface::class,
            CheckoutService::class
        );

        $this->app->bind(
            OrderRepositoryInterface::class,
            OrderRepository::class
        );

        $this->app->bind(
            OrderServiceInterface::class,
            OrderService::class
        );

        $this->app->bind(
            WishlistRepositoryInterface::class,
            WishlistRepository::class
        );

        $this->app->bind(
            WishlistServiceInterface::class,
            WishlistService::class
        );

        $this->app->bind(
            CouponRepositoryInterface::class,
            CouponRepository::class
        ); 

        $this->app->bind(
            CouponServiceInterface::class,
            CouponService::class
        );

        $this->app->bind(
            PaymentRepositoryInterface::class,
            PaymentRepository::class
        );

        $this->app->bind(
            PaymentServiceInterface::class,
            PaymentService::class
        );

        $this->app->bind(
            NotificationRepositoryInterface::class,
            NotificationRepository::class
        );

        $this->app->bind(
            NotificationServiceInterface::class,
            NotificationService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        View::composer(
            'components.storefront.header',
            StorefrontComposer::class
        );
        Order::observe(OrderObserver::class);
    }
}
