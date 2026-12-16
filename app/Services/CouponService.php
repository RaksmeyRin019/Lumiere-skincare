<?php

namespace App\Services;

use App\Interfaces\CouponRepositoryInterface;
use App\Models\Coupon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CouponService implements CouponServiceInterface
{
    public function __construct(
        protected CouponRepositoryInterface $couponRepository
    ) {}

    public function getActiveCoupons(): LengthAwarePaginator
    {
        return $this->couponRepository->getActiveCoupons();
    }

    public function getCouponById(int $id): ?Coupon
    {
        return $this->couponRepository->getCouponById($id);
    }

    public function validateCoupon(
        int $userId,
        string $code,
        float $subtotal
    ): array {
        return $this->couponRepository->validateCoupon(
            $userId,
            $code,
            $subtotal
        );
    }

    public function getUserCouponHistory(
        int $userId
    ): LengthAwarePaginator {
        return $this->couponRepository->getUserCouponHistory($userId);
    }
}
