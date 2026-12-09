<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealSchedule extends Model
{
    protected $guarded = [];
    protected $casts = ['scheduled_for' => 'date', 'is_published' => 'boolean'];
}
