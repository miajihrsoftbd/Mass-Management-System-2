<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DuePayment extends Model
{
    protected $guarded = [];
    protected $casts = ['payment_date' => 'date'];

    public function member(): BelongsTo { return $this->belongsTo(Member::class); }
}
