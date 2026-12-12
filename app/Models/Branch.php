<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{    protected function casts(): array
{
    return [
        'location' => 'array',
    ];
}
    protected $fillable = ['branch_location', 'lang', 'location', 'city_id', 'opening_hours', 'closing_hours', 'active'];
    public function customers(): HasMany {
        return $this->hasMany(Customer::class);
    }
    public function city(): BelongsTo {
        return $this->belongsTo(City::class);
    }
    public function order(): HasMany {
        return $this->hasMany(Order::class);
    }
    public function table(): HasMany {
        return $this->hasMany(Table::class);
    }
    public function reservation(): HasMany {
        return $this->hasMany(Reservation::class);
    }
    public function reservation_hours(): HasMany {
        return $this->hasMany(Reservation_Hours::class);
    }
}
