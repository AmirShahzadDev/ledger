<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCouponHistory extends Model
{
    use HasFactory;


    protected $fillable = [
        'user_id',
        'coupon_id',
        'payment_status',  
        'payment_date',   
    ];
   
    public function getUserCouponHistoryByUserId($user_id){
        return UserCouponHistory::where('user_id', $user_id)->first();
    }

    public function getUserCouponHistoryById($id){
        return UserCouponHistory::where('id', $id)->first();
    }
 
    // Function to register coupon usage
    public function registerCouponUsage($userId, $couponId)
    {
        // Create a new entry in user_coupon_history
        return self::create([
            'user_id' => $userId,
            'coupon_id' => $couponId,
            'payment_status' => "Unpaid",  // Default to unpaid when registering
            'payment_date' => null,      // Set payment date as null
        ]);
    }

// Function to update coupon usage status after payment
public function updateStatusAfterPayment($userId, $couponId)
{
    // Find the existing coupon history entry for the user and coupon
    $couponHistory = self::where('user_id', $userId)
                          ->where('coupon_id', $couponId)
                          ->first();

    // Check if the coupon history exists
    if ($couponHistory) {
        // Update the payment status and payment date
        $couponHistory->update([
            'payment_status' => 'Paid', // Change to 'Paid' after the payment
            'payment_date' => now(),    // Set the payment date to the current date
        ]);

        return $couponHistory; // Return the updated coupon history
    }

    // Optionally, you can throw an exception or return a message if the coupon history does not exist
    throw new \Exception('Coupon history not found for the given user and coupon.');
}


    // Each user coupon history belongs to one user and one coupon
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

}
