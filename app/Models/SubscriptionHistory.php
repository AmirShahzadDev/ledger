<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'user_id',
        'package_id',
        'previous_package_id',
        'new_package_id',
        'subscription_package_type',
        'stripe_id',
        'stripe_status',
        'stripe_price',
        'receipt_url',
        'brand',
        'last_four',
        'start_date',
        'end_date',
        'total_days',
        'days_used',
        'days_remaining',
        'amount_refunded',
        'amount_used',
        'action',
        'description',
        'notes',
    ];

    public static function recordUpgrade($subscription, $currentPackage, $newPackage, $user, $totalDays, $daysUsed, $remainingDays, $amountRefunded, $amountUsed, $action = 'upgrade', $notes)
    {
        return self::create([
            'company_id' => $subscription->company_id,
            'user_id' => $subscription->user_id,
            'package_id' => $subscription->package_id,
            'previous_package_id' => $subscription->package_id,
            'new_package_id' => $newPackage->id,
            'subscription_package_type' => $subscription->subscription_package_type,
            'stripe_id' => $subscription->stripe_id,
            'stripe_status' => $subscription->stripe_status,
            'stripe_price' => $subscription->stripe_price,
            'receipt_url' => $subscription->receipt_url,
            'brand' => $subscription->brand,
            'last_four' => $subscription->last_four,
            'start_date' => $user->start_date ?? now(),
            'end_date' => $user->trial_ends_at ?? null,
            'total_days' => $totalDays,
            'days_used' => $daysUsed,
            'days_remaining' => $remainingDays,
            'amount_refunded' => $amountRefunded,
            'amount_used' => $amountUsed,
            'action' => $action,
            'description' => "Upgraded from {$currentPackage->name} to {$newPackage->name}",
            'notes' => $notes,
        ]);
    }

    /**
     * Get the user associated with the subscription history
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the previous package
     */
    public function previousPackage()
    {
        return $this->belongsTo(Package::class, 'previous_package_id');
    }

    /**
     * Get the new package
     */
    public function newPackage()
    {
        return $this->belongsTo(Package::class, 'new_package_id');
    }
}
