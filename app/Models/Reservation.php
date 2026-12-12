<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = ['branch_id', 'table_id', 'customer_id', 'reserved_at', 'status', 'notes', 'from', 'until', 'reservation_hours_id'];
    public function customer():BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
    public function table(): BelongsTo {
        return $this->belongsTo(Table::class);
    }
    public function branch(): BelongsTo {
        return $this->belongsTo(Branch::class);
    }
    public function reservation_hours(): BelongsTo {
        return $this->belongsTo(Reservation_Hours::class);
    }
}
