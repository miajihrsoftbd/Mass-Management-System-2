<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Bazar extends Model { protected $guarded = []; protected $casts = ['bazar_date' => 'date']; }
