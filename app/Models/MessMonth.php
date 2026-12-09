<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessMonth extends Model
{
    protected $guarded = [];
    protected $casts = ['starts_on' => 'date', 'ends_on' => 'date'];

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'manager_id');
    }
}
