<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;
use Stripe\Stripe;
use Stripe\Coupon as StripeCoupon;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $coupons = [
            // [CHANGED] Tier1, Monthly billing - Percentage Discount
            [
                'code' => 'WELCOME1_MONTHLY_TIER1',
                'description' => '1% off on Tier1 (Monthly)',
                'discount_type' => 'percentage',
                'discount_amount' => 1.00,
                'max_uses' => 100,
                'is_active' => true,
                'expires_at' => now()->addMonths(3),
                'package_id' => 2, // Adjust to your Tier1 ID
                'billing_cycle' => 'monthly',
            ],
            // [CHANGED] Tier1, Monthly billing - Fixed Discount
            [
                'code' => 'FLAT1_MONTHLY_TIER1',
                'description' => '$1 off on Tier1 (Monthly)',
                'discount_type' => 'fixed',
                'discount_amount' => 1.00,
                'max_uses' => 50,
                'is_active' => true,
                'expires_at' => now()->addMonths(3),
                'package_id' => 2, // Adjust to your Tier1 ID
                'billing_cycle' => 'monthly',
            ],
            // [CHANGED] Tier1, Annual billing - Percentage Discount
            [
                'code' => 'WELCOME1_ANNUAL_TIER1',
                'description' => '1% off on Tier1 (Annual)',
                'discount_type' => 'percentage',
                'discount_amount' => 1.00,
                'max_uses' => 100,
                'is_active' => true,
                'expires_at' => now()->addMonths(3),
                'package_id' => 2, // Adjust to your Tier1 ID
                'billing_cycle' => 'annual',
            ],
            // [CHANGED] Tier1, Annual billing - Fixed Discount
            [
                'code' => 'FLAT1_ANNUAL_TIER1',
                'description' => '$1 off on Tier1 (Annual)',
                'discount_type' => 'fixed',
                'discount_amount' => 1.00,
                'max_uses' => 50,
                'is_active' => true,
                'expires_at' => now()->addMonths(3),
                'package_id' => 2, // Adjust to your Tier1 ID
                'billing_cycle' => 'annual',
            ],
            // [CHANGED] Tier2, Monthly billing - Percentage Discount
            [
                'code' => 'WELCOME1_MONTHLY_TIER2',
                'description' => '1% off on Tier2 (Monthly)',
                'discount_type' => 'percentage',
                'discount_amount' => 1.00,
                'max_uses' => 100,
                'is_active' => true,
                'expires_at' => now()->addMonths(2),
                'package_id' => 3, // Adjust to your Tier2 ID
                'billing_cycle' => 'monthly',
            ],
            // [CHANGED] Tier2, Monthly billing - Fixed Discount
            [
                'code' => 'FLAT1_MONTHLY_TIER2',
                'description' => '$1 off on Tier2 (Monthly)',
                'discount_type' => 'fixed',
                'discount_amount' => 1.00,
                'max_uses' => 50,
                'is_active' => true,
                'expires_at' => now()->addMonths(2),
                'package_id' => 3, // Adjust to your Tier2 ID
                'billing_cycle' => 'monthly',
            ],
            // [CHANGED] Tier2, Annual billing - Percentage Discount
            [
                'code' => 'WELCOME1_ANNUAL_TIER2',
                'description' => '1% off on Tier2 (Annual)',
                'discount_type' => 'percentage',
                'discount_amount' => 1.00,
                'max_uses' => 100,
                'is_active' => true,
                'expires_at' => now()->addMonths(2),
                'package_id' => 3, // Adjust to your Tier2 ID
                'billing_cycle' => 'annual',
            ],
            // [CHANGED] Tier2, Annual billing - Fixed Discount
            [
                'code' => 'FLAT1_ANNUAL_TIER2',
                'description' => '$1 off on Tier2 (Annual)',
                'discount_type' => 'fixed',
                'discount_amount' => 1.00,
                'max_uses' => 50,
                'is_active' => true,
                'expires_at' => now()->addMonths(2),
                'package_id' => 3, // Adjust to your Tier2 ID
                'billing_cycle' => 'annual',
            ],
        ];

        foreach ($coupons as $couponData) {
            // Check if coupon already exists in database
            $existingCoupon = Coupon::where('code', $couponData['code'])->first();

            if ($existingCoupon) {
                $this->command->info("Coupon '{$couponData['code']}' already exists, skipping.");
                continue;
            }

            // Check if coupon exists in Stripe
            $existingStripeCoupon = null;
            try {
                $stripeCoupons = StripeCoupon::all(['limit' => 100]);
                foreach ($stripeCoupons->data as $stripeCoupon) {
                    if ($stripeCoupon->name === $couponData['code']) {
                        $existingStripeCoupon = $stripeCoupon;
                        break;
                    }
                }
            } catch (\Exception $e) {
                $this->command->error("Error checking Stripe coupon: " . $e->getMessage());
            }

            $stripeCouponId = null;

            if ($existingStripeCoupon) {
                $this->command->info("Stripe coupon '{$couponData['code']}' already exists, using ID: {$existingStripeCoupon->id}");
                $stripeCouponId = $existingStripeCoupon->id;
            } else {
                // Create Stripe coupon
                try {
                    $stripeCouponParams = [
                        'name' => $couponData['code'],
                        'duration' => 'once',
                    ];

                    if ($couponData['discount_type'] === 'percentage') {
                        $stripeCouponParams['percent_off'] = $couponData['discount_amount'];
                    } else {
                        $stripeCouponParams['amount_off'] = $couponData['discount_amount'] * 100; // Convert to cents
                        $stripeCouponParams['currency'] = 'usd';
                    }

                    if ($couponData['expires_at']) {
                        $stripeCouponParams['redeem_by'] = $couponData['expires_at']->getTimestamp();
                    }

                    if ($couponData['max_uses']) {
                        $stripeCouponParams['max_redemptions'] = $couponData['max_uses'];
                    }

                    $stripeCoupon = StripeCoupon::create($stripeCouponParams);
                    $stripeCouponId = $stripeCoupon->id;
                    $this->command->info("Created Stripe coupon '{$couponData['code']}' with ID: {$stripeCouponId}");
                } catch (\Exception $e) {
                    $this->command->error("Error creating Stripe coupon: " . $e->getMessage());
                    continue;
                }
            }

            // Create database coupon
            try {
                Coupon::create([
                    'code' => $couponData['code'],
                    'description' => $couponData['description'],
                    'discount_type' => $couponData['discount_type'],
                    'discount_amount' => $couponData['discount_amount'],
                    'max_uses' => $couponData['max_uses'],
                    'is_active' => $couponData['is_active'],
                    'expires_at' => $couponData['expires_at'],
                    'stripe_coupon_id' => $stripeCouponId,
                    'package_id' => $couponData['package_id'],
                    'billing_cycle' => $couponData['billing_cycle'],
                ]);
                $this->command->info("Created database coupon for {$couponData['code']}");
            } catch (\Exception $e) {
                $this->command->error("Error creating database coupon: " . $e->getMessage());
            }
        }
    }
}