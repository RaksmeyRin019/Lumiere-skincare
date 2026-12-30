<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            ['code' => 'WELCOME10', 'type' => 'percentage', 'value' => 10, 'minimum_order_amount' => 20, 'maximum_discount' => 10, 'usage_limit' => 500, 'usage_per_user' => 1],
            ['code' => 'LUMIERE15', 'type' => 'percentage', 'value' => 15, 'minimum_order_amount' => 40, 'maximum_discount' => 15, 'usage_limit' => 300, 'usage_per_user' => 2],
            ['code' => 'SAVE5', 'type' => 'fixed', 'value' => 5, 'minimum_order_amount' => 25, 'maximum_discount' => null, 'usage_limit' => 200, 'usage_per_user' => 1],
            ['code' => 'SKINCARE20', 'type' => 'percentage', 'value' => 20, 'minimum_order_amount' => 60, 'maximum_discount' => 20, 'usage_limit' => 100, 'usage_per_user' => 1],
            ['code' => 'FREESHIP', 'type' => 'fixed', 'value' => 0, 'minimum_order_amount' => 30, 'maximum_discount' => null, 'usage_limit' => 500, 'usage_per_user' => 3],
        ];

        foreach ($coupons as $coupon) {
            DB::table('coupons')->updateOrInsert(
                ['code' => $coupon['code']],
                $coupon + [
                    'used_count' => 0,
                    'starts_at' => now()->subDay(),
                    'expires_at' => now()->addMonths(6),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
