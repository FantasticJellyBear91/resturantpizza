<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Table extends Model
{
    protected $fillable = ['branch_id', 'table_number', 'amount_of_chairs', 'location', 'is_available'];
    public function branch(): BelongsTo
    {
        return $this->belongsTo(branch::class);
    }
    public function reservation(): HasMany {
        return $this->hasMany(Reservation::class);
    }
}
