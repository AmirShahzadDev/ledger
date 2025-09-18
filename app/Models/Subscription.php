<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;


class Subscription extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $fillable = [
        'company_id',
        'package_id',
        'package_billing_monthly',
        'package_billing_yearly',
        'user_id',
        'coupon_id',
        'type',
        'stripe_id',
        'stripe_status',
        'stripe_price',
        'currency',
        'trial_ends_at',
        'ends_at',
        'refunded_at',
        'current_period_start',
        'current_period_end',
        'canceled_at',
        'past_due_date',
        'brand',
        'last_four',
        'receipt_url',
        'payment_instance',
        'stripe_schedule_id',
        'next_package_id',
        'next_stripe_price_id',
        'next_package_billing_monthly',
        'next_package_billing_yearly',
        'pending_deletion_at',
        'revenuecat_user_id',
        'pause_start_date',
        'pause_scheduled',
        'is_free_trial',
        'needs_renewal',
    ];


    // Replace $dates with $casts
    // protected $casts = [
    //     'current_period_start' => 'datetime',
    //     'current_period_end' => 'datetime',
    //     'trial_ends_at' => 'datetime',
    //     'ends_at' => 'datetime',
    //     'canceled_at' => 'datetime',
    // ];

    protected $casts = [
        'current_period_start' => 'datetime',
        'current_period_end' => 'datetime',
        'trial_ends_at' => 'datetime',
        'ends_at' => 'datetime',
        'canceled_at' => 'datetime',
        'package_billing_monthly' => 'boolean',
        'created_at' => 'datetime',
        'refunded_at' => 'datetime',
        'pending_deletion_at' => 'datetime',
        'past_due_date' => 'datetime',
        'pause_start_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($subscription) {
            if (is_null($subscription->package_billing_monthly)) {
                $subscription->package_billing_monthly = false;
            }
        });
    }

    // public function package()
    // {
    //     return $this->belongsTo('App\Models\Package', 'package_id')->withDefault();
    // }

    // public function user()
    // {
    //     return $this->belongsTo('App\Models\User', 'user_id')->withDefault();
    // }

    //new stripe subscription code start
    /**
     * Get the user that owns the subscription.
     */
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

    /**
     * Get the company that owns the subscription.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the package for this subscription.
     */
    // public function package()
    // {
    //     return $this->belongsTo(Package::class);
    // }

    /**
     * Get the subscription items for this subscription.
     */
    // public function items()
    // {
    //     return $this->hasMany(SubscriptionItem::class);
    // }

    /**
     * Determine if the subscription is active.
     *
     * @return bool
     */
    // public function isActive()
    // {
    //     return $this->stripe_status === 'active' || $this->stripe_status === 'trialing';
    // }

    /**
     * Determine if the subscription is cancelled.
     *
     * @return bool
     */
    public function isCancelled()
    {
        return !is_null($this->ends_at);
    }

    /**
     * Determine if the subscription is on a trial.
     *
     * @return bool
     */
    public function onTrial()
    {
        return $this->stripe_status === 'trialing';
    }

    /**
     * Determine if the subscription has a pending payment.
     *
     * @return bool
     */
    public function hasPendingPayment()
    {
        return $this->stripe_status === 'past_due' || $this->stripe_status === 'incomplete';
    }

    /**
     * Cancel the subscription.
     *
     * @param bool $immediately Whether to cancel immediately or at period end
     * @return $this
     */
    public function cancel($immediately = false)
    {
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        $subscription = \Stripe\Subscription::retrieve($this->stripe_id);

        if ($immediately) {
            $stripeSubscription = $subscription->cancel();
            $this->stripe_status = $stripeSubscription->status;
            $this->ends_at = now();
        } else {
            $subscription->cancel_at_period_end = true;
            $stripeSubscription = $subscription->save();
            $this->ends_at = $stripeSubscription->cancel_at ? date('Y-m-d H:i:s', $stripeSubscription->cancel_at) : null;
        }

        $this->save();

        return $this;
    }
    //new stripe subscription code end

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function isActive()
    {
        return $this->stripe_status === 'active';
    }


    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function items()
    {
        return $this->hasMany(SubscriptionItem::class);
    }

    public function getTotalQuantityAttribute()
    {
        return $this->items()->sum('quantity');
    }


    // public function getEndDate()
    // {
    //     if ($this->ends_at) {
    //         return $this->ends_at;
    //     }

    //     if ($this->canceled_at) {
    //         $isMonthly = filter_var($this->package_billing_monthly, FILTER_VALIDATE_BOOLEAN);
    //         $billingUnit = $isMonthly ? 'month' : 'year';

    //         try {
    //             return \Carbon\Carbon::parse($this->canceled_at)->add(1, $billingUnit);
    //         } catch (\Exception $e) {
    //             \Log::error('getEndDate error: ' . $e->getMessage());
    //             return null;
    //         }
    //     }

    //     return null;
    // }

    // public function getNextBillingDate()
    // {
    //     try {
    //         if ($this->stripe_status !== 'active') {
    //             return null;
    //         }

    //         if ($this->current_period_end) {
    //             return \Carbon\Carbon::parse($this->current_period_end);
    //         }

    //         $unit = $this->package_billing_monthly ? 'month' : 'year';

    //         return $this->created_at ? $this->created_at->copy()->add(1, $unit) : null;
    //     } catch (\Exception $e) {
    //         \Log::error('getNextBillingDate error: ' . $e->getMessage());
    //         return null;
    //     }
    // }

    public function getEndDate()
    {
        if ($this->ends_at) {
            return $this->ends_at;
        }

        if ($this->canceled_at) {
            $isMonthly = filter_var($this->package_billing_monthly, FILTER_VALIDATE_BOOLEAN);
            $billingUnit = $isMonthly ? 'month' : 'year';

            try {
                return \Carbon\Carbon::parse($this->canceled_at)->add(1, $billingUnit);
            } catch (\Exception $e) {
                // Log::error('getEndDate error for subscription: ' . $this->id, [
                //     'error' => $e->getMessage(),
                //     'canceled_at' => $this->canceled_at,
                //     'package_billing_monthly' => $this->package_billing_monthly,
                //     'billingUnit' => $billingUnit,
                // ]);
                return null;
            }
        }

        return null;
    }

    public function getNextBillingDate()
    {
        try {
            if ($this->stripe_status !== 'active') {
                return null;
            }

            if ($this->current_period_end instanceof \Carbon\Carbon) {
                return \Carbon\Carbon::parse($this->current_period_end);
            }

            $unit = $this->package_billing_monthly ? 'month' : 'year';

            return $this->created_at ? $this->created_at->copy()->add(1, $unit) : null;
        } catch (\Exception $e) {
            // Log::error('getNextBillingDate error for subscription: ' . $this->id, [
            //     'error' => $e->getMessage(),
            //     'stripe_status' => $this->stripe_status,
            //     'current_period_end' => $this->current_period_end,
            //     'created_at' => $this->created_at,
            //     'package_billing_monthly' => $this->package_billing_monthly,
            //     'unit' => $unit ?? 'N/A',
            // ]);
            return null;
        }
    }

    //latest changes we now 

    // Relationship with SubscriptionCouponHistory
    public function couponHistories()
    {
        return $this->hasMany(SubscriptionCouponHistory::class, 'subscription_id', 'id');
    }

    // Method to get the latest applied coupon history
    public function latestCouponHistory()
    {
        return $this->couponHistories()
            ->orderBy('applied_at', 'desc')
            ->first();
    }

    // Accessor to get the latest coupon directly (optional)
    public function getLatestCouponAttribute()
    {
        $latestHistory = $this->latestCouponHistory();
        return $latestHistory ? $latestHistory->coupon : null;
    }
}
