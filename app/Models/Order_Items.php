<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order_Items extends Model
{
    protected $table = 'order_items';
    protected $fillable = ['menu_id', 'count', 'price', 'order_id'];
    public function Order(): BelongsTo {
        return $this->belongsTo(Order::class);
    }
    public function Menu(): BelongsTo {
        return $this->belongsTo(Menu::class);
    }
}
