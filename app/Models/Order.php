<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected function casts(): array
    {
        return [
            'location' => 'array',
        ];
    }
    protected $fillable = ['customer_id', 'serial_order', 'location', 'branch_id'];
    public function order_items(): HasMany {
        return $this->hasMany(Order_Items::class);
    }
    public function customer(): BelongsTo {
        return $this->belongsTo(Customer::class);
    }
    public function branch(): BelongsTo {
        return $this->belongsTo(Branch::class);
    }
}
