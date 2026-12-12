<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    protected function casts(): array
    {
        return [
            'location' => 'array',
        ];
    }
    protected $fillable = ['first_name', 'last_name', 'phone_number', 'city_id', 'branch_id', 'location'];
    public function Branch(): BelongsTo {
        return $this->belongsTo(Branch::class);
    }
    public function City(): BelongsTo {

        return $this->belongsTo(City::class);
    }
    public function Order(): HasMany {
        return $this->hasMany(Order::class);
    }
    public function reservation(): HasMany {
        return $this->hasMany(Reservation::class);
    }
}
