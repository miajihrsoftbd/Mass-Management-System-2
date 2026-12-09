<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuaBill extends Model
{
    protected $guarded = [];
    protected $casts = ['bill_date' => 'date', 'payment_date' => 'date'];
}
