<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CouponServiceInterface;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function __construct(
        protected CouponServiceInterface $couponService
    ) {}

    // GET /api/coupons
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => $this->couponService->getActiveCoupons(),
        ]);
    }

    // GET /api/coupons/{id}
    public function show(int $id)
    {
        $coupon = $this->couponService->getCouponById($id);

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Coupon not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $coupon,
        ]);
    }

    // POST /api/coupons/validate
    public function validateCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:100'],
            'subtotal' => ['required', 'numeric', 'min:0.01'],
        ]);

        $result = $this->couponService->validateCoupon(
            $request->user()->id,
            $validated['code'],
            (float) $validated['subtotal']
        );

        if (!$result['valid']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'data' => [
                'coupon' => $result['coupon'],
                'subtotal' => $result['subtotal'],
                'discount_amount' => $result['discount_amount'],
                'total' => $result['total'],
            ],
        ]);
    }

    // GET /api/my-coupons
    public function history(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $this->couponService->getUserCouponHistory(
                $request->user()->id
            ),
        ]);
    }
}
