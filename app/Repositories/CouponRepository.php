<?php

namespace App\Repositories;

use App\Interfaces\CouponRepositoryInterface;
use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CouponRepository implements CouponRepositoryInterface
{
    /**
     * Get coupons that are currently available.
     */
    public function getActiveCoupons(): LengthAwarePaginator
    {
        $now = now();

        return Coupon::query()
            ->where('is_active', true)
            ->where(function ($query) use ($now) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', $now);
            })
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                    ->orWhereColumn('used_count', '<', 'usage_limit');
            })
            ->orderByDesc('created_at')
            ->paginate(10);
    }

    /**
     * Get an active coupon by ID.
     */
    public function getCouponById(int $id): ?Coupon
    {
        $now = now();

        return Coupon::query()
            ->where('id', $id)
            ->where('is_active', true)
            ->where(function ($query) use ($now) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', $now);
            })
            ->first();
    }

    /**
     * Validate a coupon and calculate its discount.
     */
    public function validateCoupon(
        int $userId,
        string $code,
        float $subtotal
    ): array {
        $coupon = Coupon::query()
            ->whereRaw('LOWER(code) = ?', [strtolower(trim($code))])
            ->first();

        if (!$coupon) {
            return [
                'valid' => false,
                'message' => 'Coupon code not found.',
            ];
        }

        $now = now();

        if (!$coupon->is_active) {
            return [
                'valid' => false,
                'message' => 'This coupon is inactive.',
            ];
        }

        if ($coupon->starts_at && $now->lt($coupon->starts_at)) {
            return [
                'valid' => false,
                'message' => 'This coupon is not available yet.',
            ];
        }

        if ($coupon->expires_at && $now->gt($coupon->expires_at)) {
            return [
                'valid' => false,
                'message' => 'This coupon has expired.',
            ];
        }

        if (
            $coupon->usage_limit !== null &&
            $coupon->used_count >= $coupon->usage_limit
        ) {
            return [
                'valid' => false,
                'message' => 'This coupon usage limit has been reached.',
            ];
        }

        if ($subtotal <= 0) {
            return [
                'valid' => false,
                'message' => 'Order subtotal must be greater than zero.',
            ];
        }

        if (
            $subtotal < (float) $coupon->minimum_order_amount
        ) {
            return [
                'valid' => false,
                'message' => 'Your order does not meet the minimum order amount.',
            ];
        }

        // Check how many times this customer has used the coupon.
        if ($coupon->usage_per_user !== null) {
            $userUsageCount = CouponUsage::query()
                ->where('coupon_id', $coupon->id)
                ->where('user_id', $userId)
                ->count();

            if ($userUsageCount >= $coupon->usage_per_user) {
                return [
                    'valid' => false,
                    'message' => 'You have reached the usage limit for this coupon.',
                ];
            }
        }

        // Calculate discount.
        if ($coupon->type === 'percentage') {
            $discount = $subtotal * ((float) $coupon->value / 100);

            if ($coupon->maximum_discount !== null) {
                $discount = min(
                    $discount,
                    (float) $coupon->maximum_discount
                );
            }
        } elseif ($coupon->type === 'fixed') {
            $discount = (float) $coupon->value;
        } else {
            return [
                'valid' => false,
                'message' => 'Unsupported coupon discount type.',
            ];
        }

        // Discount cannot exceed the subtotal.
        $discount = min($discount, $subtotal);
        $discount = round($discount, 2);

        return [
            'valid' => true,
            'message' => 'Coupon applied successfully.',
            'coupon' => $coupon,
            'subtotal' => round($subtotal, 2),
            'discount_amount' => $discount,
            'total' => round($subtotal - $discount, 2),
        ];
    }

    /**
     * Get coupon usage history for a customer.
     */
    public function getUserCouponHistory(
        int $userId
    ): LengthAwarePaginator {
        return CouponUsage::query()
            ->where('user_id', $userId)
            ->with(['coupon', 'order'])
            ->orderByDesc('used_at')
            ->paginate(10);
    }
}