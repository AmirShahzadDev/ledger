<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteVisitors extends Model
{
    use HasFactory;

    protected $fillable = [
        'ip_address', 'visit_count','visited_at'
    ];

    public function getSiteVisitorsList(){

        return SiteVisitors::orderBy('id','DESC');

    }

    
}
