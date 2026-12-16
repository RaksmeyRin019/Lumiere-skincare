<?php

namespace App\Providers;

use App\Interfaces\AddressRepositoryInterface;
use App\Interfaces\CartRepositoryInterface;
use App\Interfaces\CheckoutRepositoryInterface;
use App\Interfaces\OrderRepositoryInterface;
use App\Interfaces\ProductRepositoryInterface;
use App\Repositories\AddressRepository;
use App\Repositories\CartRepository;
use App\Repositories\CheckoutRepository;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use App\Services\AddressService;
use App\Services\AddressServiceInterface;
use App\Services\CartService;
use App\Services\CartServiceInterface;
use App\Services\CheckoutService;
use App\Services\CheckoutServiceInterface;
use App\Services\OrderService;
use App\Services\OrderServiceInterface;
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
    }
}
