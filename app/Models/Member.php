<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $guarded = [];
    protected $casts = ['joining_date' => 'date'];

    public function meals(): HasMany { return $this->hasMany(Meal::class); }
    public function deposits(): HasMany { return $this->hasMany(Deposit::class); }
    public function documents(): HasMany { return $this->hasMany(MemberDocument::class); }
}
