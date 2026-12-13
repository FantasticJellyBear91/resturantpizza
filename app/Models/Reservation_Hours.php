<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservation_Hours extends Model
{
    protected $fillable = ['from', 'to', 'branch_id'];
    public function branch(): BelongsTo {
     return $this->belongsTo(Branch::class);
    }
    public function reservation(): HasMany {
        return $this->hasMany(Reservation::class, 'reservation_hours_id');
    }
    protected $table = 'reservation_hours';
}
