<?php

namespace App\Services;

use App\Models\Coupon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CouponServiceInterface
{
    public function getActiveCoupons(): LengthAwarePaginator;

    public function getCouponById(int $id): ?Coupon;

    public function validateCoupon(
        int $userId,
        string $code,
        float $subtotal
    ): array;

    public function getUserCouponHistory(
        int $userId
    ): LengthAwarePaginator;
}
