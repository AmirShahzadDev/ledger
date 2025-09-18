<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'user_id',
        'name',
        'email',
        'amount',
        'reason',
        'note',
        'status',
    ];

    public function storeRefund($object)
    {

        $refund = new Refund();

        $refund->company_id = $object['company_id'];
        $refund->user_id = $object['user_id'];
        $refund->name = $object['name'];
        $refund->email = $object['email'];
        $refund->amount = $object['amount'];
        $refund->refund_reason = $object['refund_reason'];
        $refund->note = $object['note'];
        $refund->stripe_id = $object['stripe_id'];
        $refund->payment_instance = $object['payment_instance'];
        $refund->status = 'pending';

        if ($refund->save()) {
            return $refund;
        }

        return false;
    }

    public function getRefundByUserId($user_id)
    {
        return Refund::where('user_id', $user_id)->first();
    }

    public function getAllRefunds()
    {
        return Refund::all();
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
