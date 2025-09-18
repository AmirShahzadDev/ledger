<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginLog extends Model
{
    use HasFactory;

    use HasFactory;

    protected $table = 'login_logs';

    // Define the fillable attributes (to allow mass assignment)
    protected $fillable = [
        'user_id',
        'company_id',
        'login_time',
    ];

    // Define a relationship to the User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
