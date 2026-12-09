<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Meal extends Model { protected $guarded = []; protected $casts = ['meal_date' => 'date']; public function member() { return $this->belongsTo(Member::class); } public function enteredBy() { return $this->belongsTo(User::class, 'entered_by'); } }
