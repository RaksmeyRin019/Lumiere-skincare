# Lumière Skincare – Laravel REST API

A RESTful API backend for the Lumière Skincare E-Commerce Platform.

## Technologies
- Laravel 13
- PHP
- MySQL
- Laravel Sanctum
- ABA PayWay Payment Gateway

## Features
- Authentication and authorization
- Product, category, brand, and skin type management
- Shopping cart and wishlist
- Checkout and order management
- Coupon management
- Payment integration (ABA PayWay, KHQR, Bank Transfer, COD)
- Product reviews
- Customer notifications

## Installation

```bash
git clone https://github.com/YOUR_USERNAME/lumiere-skincare-laravel-api.git
cd lumiere-skincare-laravel-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Configure your database and environment variables in `.env` before running migrations.