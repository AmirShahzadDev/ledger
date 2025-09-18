<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionCouponHistory extends Model
{
    use HasFactory;

    protected $table = 'subscription_coupon_histories';

     protected $fillable = [
        'subscription_id',
        'coupon_id',
        'stripe_coupon_id',
        'package_id',
        'is_monthly',
        'is_yearly',
        'discount_amount',
        'action',
        'applied_at',
    ];

    protected $dates = [
        'applied_at',
    ];

    // Relationship with Subscription
    public function subscription()
    {
        return $this->belongsTo(Subscription::class, 'subscription_id', 'id');
    }

    // Optionally, add relationships with Coupon and Package if needed
    public function coupon()
    {
        return $this->belongsTo(Coupon::class, 'coupon_id', 'id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id', 'id');
    }
}
