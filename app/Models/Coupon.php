<?php

namespace App\Models;

use CH;
use Carbon\Carbon;
use App\Models\Package;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\Coupon as StripeCoupon;
use Illuminate\Support\Facades\Log;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'description',
        'discount_type',
        'discount_amount',
        'max_uses',
        'used_count',
        'is_active',
        'expires_at',
        'stripe_coupon_id',
        'package_id',
        'billing_cycle'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    // public static function storeCoupon(array $couponData)
    // {
    //     return DB::transaction(function () use ($couponData) {
    //         Stripe::setApiKey(config('services.stripe.secret'));

    //         // Check if coupon already exists in database
    //         $existingCoupon = self::where('code', $couponData['code'])->first();

    //         if ($existingCoupon) {
    //             Log::info("Coupon '{$couponData['code']}' already exists, skipping.");
    //             return $existingCoupon;
    //         }

    //         // Check if coupon exists in Stripe
    //         $existingStripeCoupon = null;
    //         try {
    //             $stripeCoupons = StripeCoupon::all(['limit' => 100]);
    //             foreach ($stripeCoupons->data as $stripeCoupon) {
    //                 if ($stripeCoupon->name === $couponData['code']) {
    //                     $existingStripeCoupon = $stripeCoupon;
    //                     break;
    //                 }
    //             }
    //         } catch (\Exception $e) {
    //             Log::error("Error checking Stripe coupon: " . $e->getMessage());
    //             throw $e;
    //         }

    //         $stripeCouponId = null;

    //         if ($existingStripeCoupon) {
    //             Log::info("Stripe coupon '{$couponData['code']}' already exists, using ID: {$existingStripeCoupon->id}");
    //             $stripeCouponId = $existingStripeCoupon->id;
    //         } else {
    //             // Create Stripe coupon
    //             try {
    //                 $stripeCouponParams = [
    //                     'name' => $couponData['code'],
    //                     'duration' => 'once',
    //                 ];

    //                 if ($couponData['discount_type'] === 'percentage') {
    //                     $stripeCouponParams['percent_off'] = $couponData['discount_amount'];
    //                 } else {
    //                     $stripeCouponParams['amount_off'] = $couponData['discount_amount'] * 100; // Convert to cents
    //                     $stripeCouponParams['currency'] = 'usd';
    //                 }

    //                 if (isset($couponData['expires_at'])) {
    //                     $stripeCouponParams['redeem_by'] = strtotime($couponData['expires_at']);
    //                 }

    //                 if (isset($couponData['max_uses'])) {
    //                     $stripeCouponParams['max_redemptions'] = $couponData['max_uses'];
    //                 }

    //                 $stripeCoupon = StripeCoupon::create($stripeCouponParams);
    //                 $stripeCouponId = $stripeCoupon->id;
    //                 Log::info("Created Stripe coupon '{$couponData['code']}' with ID: {$stripeCouponId}");
    //             } catch (\Exception $e) {
    //                 Log::error("Error creating Stripe coupon: " . $e->getMessage());
    //                 throw $e;
    //             }
    //         }

    //         // Create database coupon
    //         try {
    //             $coupon = self::create([
    //                 'code' => $couponData['code'],
    //                 'description' => $couponData['description'] ?? null,
    //                 'discount_type' => $couponData['discount_type'],
    //                 'discount_amount' => $couponData['discount_amount'],
    //                 'max_uses' => $couponData['max_uses'] ?? null,
    //                 'is_active' => $couponData['is_active'] ?? true,
    //                 'expires_at' => $couponData['expires_at'] ?? null,
    //                 'stripe_coupon_id' => $stripeCouponId,
    //             ]);
    //             Log::info("Created database coupon for {$couponData['code']}");
    //             return $coupon;
    //         } catch (\Exception $e) {
    //             Log::error("Error creating database coupon: " . $e->getMessage());
    //             throw $e;
    //         }
    //     });
    // }

    public static function storeCoupon(array $couponData)
    {
        return DB::transaction(function () use ($couponData) {
            Stripe::setApiKey(config('services.stripe.secret'));

            // Check if coupon already exists in database
            $existingCoupon = self::where('code', $couponData['code'])->first();

            if ($existingCoupon) {
                Log::info("Coupon '{$couponData['code']}' already exists, skipping.");
                return $existingCoupon;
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
                Log::error("Error checking Stripe coupon: " . $e->getMessage());
                throw $e;
            }

            $stripeCouponId = null;

            if ($existingStripeCoupon) {
                Log::info("Stripe coupon '{$couponData['code']}' already exists, using ID: {$existingStripeCoupon->id}");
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

                    if (isset($couponData['expires_at'])) {
                        // Convert to UTC timestamp and ensure it's in the future
                        $expiresAt = Carbon::parse($couponData['expires_at'])->tz('UTC')->getTimestamp();
                        $now = Carbon::now('UTC')->getTimestamp();
                        if ($expiresAt <= $now) {
                            throw new \Exception("Expiry date ({$couponData['expires_at']}) must be in the future.");
                        }
                        $stripeCouponParams['redeem_by'] = $expiresAt;
                    }

                    if (isset($couponData['max_uses'])) {
                        $stripeCouponParams['max_redemptions'] = $couponData['max_uses'];
                    }

                    $stripeCoupon = StripeCoupon::create($stripeCouponParams);
                    $stripeCouponId = $stripeCoupon->id;
                    Log::info("Created Stripe coupon '{$couponData['code']}' with ID: {$stripeCouponId}");
                } catch (\Exception $e) {
                    Log::error("Error creating Stripe coupon: " . $e->getMessage());
                    throw $e;
                }
            }

            // Create database coupon
            try {
                $coupon = self::create([
                    'code' => $couponData['code'],
                    'description' => $couponData['description'] ?? null,
                    'discount_type' => $couponData['discount_type'],
                    'discount_amount' => $couponData['discount_amount'],
                    'max_uses' => $couponData['max_uses'] ?? null,
                    'is_active' => $couponData['is_active'] ?? true,
                    'expires_at' => $couponData['expires_at'] ?? null,
                    'stripe_coupon_id' => $stripeCouponId,
                    'package_id' => $couponData['package_id'] ?? null,
                    'billing_cycle' => $couponData['billing_cycle'] ?? null,
                ]);
                Log::info("Created database coupon for {$couponData['code']}");
                return $coupon;
            } catch (\Exception $e) {
                Log::error("Error creating database coupon: " . $e->getMessage());
                throw $e;
            }
        });
    }

    // public static function updateCoupon(array $couponData)
    // {
    //     return DB::transaction(function () use ($couponData) {
    //         $couponId = $couponData['coupon_id'];
    //         $coupon = self::findOrFail($couponId);

    //         // Check if coupon has been used (used_count > 0)
    //         if ($coupon->used_count > 0) {
    //             // Prevent changes to discount_amount and discount_type if used
    //             unset($couponData['discount_amount']);
    //             unset($couponData['discount_type']);
    //             Log::info("Coupon {$coupon->code} has been used, discount_amount and discount_type cannot be updated.");
    //         }

    //         // Prepare updatable fields
    //         $updatableData = array_intersect_key($couponData, array_flip([
    //             'code',
    //             'description',
    //             'discount_type',
    //             'discount_amount',
    //             'max_uses',
    //             'is_active',
    //             'expires_at',
    //         ]));

    //         // Update Stripe coupon if discount-related fields changed and not used
    //         if (($coupon->used_count == 0) && (isset($couponData['discount_amount']) || isset($couponData['discount_type']))) {
    //             Stripe::setApiKey(config('services.stripe.secret'));
    //             try {
    //                 $stripeCouponParams = [
    //                     'name' => $coupon->code,
    //                     'duration' => 'once',
    //                 ];

    //                 if (isset($updatableData['discount_type']) && $updatableData['discount_type'] === 'percentage') {
    //                     $stripeCouponParams['percent_off'] = $updatableData['discount_amount'] ?? $coupon->discount_amount;
    //                 } elseif (isset($updatableData['discount_type']) && $updatableData['discount_type'] === 'fixed') {
    //                     $stripeCouponParams['amount_off'] = ($updatableData['discount_amount'] ?? $coupon->discount_amount) * 100; // Convert to cents
    //                     $stripeCouponParams['currency'] = 'usd';
    //                 }

    //                 if (isset($updatableData['expires_at'])) {
    //                     $stripeCouponParams['redeem_by'] = strtotime($updatableData['expires_at']);
    //                 }

    //                 if (isset($updatableData['max_uses'])) {
    //                     $stripeCouponParams['max_redemptions'] = $updatableData['max_uses'];
    //                 }

    //                 $stripeCoupon = StripeCoupon::update($coupon->stripe_coupon_id, $stripeCouponParams);
    //                 Log::info("Updated Stripe coupon {$coupon->code} with ID: {$coupon->stripe_coupon_id}");
    //             } catch (\Exception $e) {
    //                 Log::error("Error updating Stripe coupon: " . $e->getMessage());
    //                 throw $e;
    //             }
    //         }

    //         // Update database coupon
    //         try {
    //             $coupon->update($updatableData);
    //             Log::info("Updated database coupon for {$coupon->code}");
    //             return $coupon;
    //         } catch (\Exception $e) {
    //             Log::error("Error updating database coupon: " . $e->getMessage());
    //             throw $e;
    //         }
    //     });
    // }

    public static function updateCoupon(array $couponData)
    {
        return DB::transaction(function () use ($couponData) {
            $couponId = $couponData['coupon_id'];
            $coupon = self::findOrFail($couponId);

            // Check if coupon has been used (used_count > 0)
            if ($coupon->used_count > 0) {
                // Prevent changes to discount_amount and discount_type if used
                unset($couponData['discount_amount']);
                unset($couponData['discount_type']);
                Log::info("Coupon {$coupon->code} has been used, discount_amount and discount_type cannot be updated.");
            }

            // Prepare updatable fields
            $updatableData = array_intersect_key($couponData, array_flip([
                'code',
                'description',
                'discount_type',
                'discount_amount',
                'max_uses',
                'is_active',
                'expires_at',
                'package_id',
                'billing_cycle',
            ]));

            // Update Stripe coupon if discount-related fields changed and not used
            if ($coupon->used_count == 0 && (isset($couponData['discount_amount']) || isset($couponData['discount_type']) || isset($couponData['expires_at']) || isset($couponData['max_uses']))) {
                Stripe::setApiKey(config('services.stripe.secret'));
                try {
                    $stripeCouponParams = [
                        'name' => $coupon->code,
                        'duration' => 'once',
                    ];

                    if (isset($updatableData['discount_type']) && $updatableData['discount_type'] === 'percentage') {
                        $stripeCouponParams['percent_off'] = $updatableData['discount_amount'] ?? $coupon->discount_amount;
                    } elseif (isset($updatableData['discount_type']) && $updatableData['discount_type'] === 'fixed') {
                        $stripeCouponParams['amount_off'] = ($updatableData['discount_amount'] ?? $coupon->discount_amount) * 100; // Convert to cents
                        $stripeCouponParams['currency'] = 'usd';
                    }

                    if (isset($updatableData['expires_at'])) {
                        // Convert to UTC timestamp and ensure it's in the future
                        $expiresAt = Carbon::parse($updatableData['expires_at'])->tz('UTC')->getTimestamp();
                        $now = Carbon::now('UTC')->getTimestamp();
                        if ($expiresAt <= $now) {
                            throw new \Exception("Expiry date ({$updatableData['expires_at']}) must be in the future.");
                        }
                        $stripeCouponParams['redeem_by'] = $expiresAt;
                    }

                    if (isset($updatableData['max_uses'])) {
                        $stripeCouponParams['max_redemptions'] = $updatableData['max_uses'];
                    }

                    $stripeCoupon = StripeCoupon::update($coupon->stripe_coupon_id, $stripeCouponParams);
                    Log::info("Updated Stripe coupon {$coupon->code} with ID: {$coupon->stripe_coupon_id}");
                } catch (\Exception $e) {
                    Log::error("Error updating Stripe coupon: " . $e->getMessage());
                    throw $e;
                }
            }

            // Update database coupon
            try {
                $coupon->update($updatableData);
                Log::info("Updated database coupon for {$coupon->code}");
                return $coupon;
            } catch (\Exception $e) {
                Log::error("Error updating database coupon: " . $e->getMessage());
                throw $e;
            }
        });
    }

    public function deleteCoupon()
    {
        $coupon = $this; // Current Eloquent model instance

        return DB::transaction(function () use ($coupon) {
            Stripe::setApiKey(config('services.stripe.secret'));

            // Delete Stripe coupon
            try {
                if ($coupon->stripe_coupon_id) {
                    $stripeCoupon = \Stripe\Coupon::retrieve($coupon->stripe_coupon_id);
                    $stripeCoupon->delete();
                    Log::info("Deleted Stripe coupon with ID: {$coupon->stripe_coupon_id}");
                }
            } catch (\Exception $e) {
                Log::error("Error deleting Stripe coupon: " . $e->getMessage());
                throw $e;
            }

            // Delete from local DB
            try {
                $coupon->delete();
                Log::info("Deleted database coupon for {$coupon->code}");
                return true;
            } catch (\Exception $e) {
                Log::error("Error deleting database coupon: " . $e->getMessage());
                throw $e;
            }
        });
    }

    public static function getCouponsForYajra()
    {
        return self::where('is_active', true)
            ->where('expires_at', '>', now())
            ->get();
    }


    public function isValid()
    {
        // Check if coupon is active
        if (!$this->is_active) {
            return false;
        }

        // Check if coupon has expired
        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        // Check if max uses reached
        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return false;
        }

        return true;
    }

    public function incrementUsage()
    {
        $this->used_count++;
        $this->save();
    }
}
