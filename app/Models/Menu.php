<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable=['category_id', 'title', 'price', 'image'];
    public  function category(): BelongsTo {

        return $this->belongsTo(category::class);
    }
    public function Order_Items(): HasMany {
        return $this->hasMany(Order_Items::class);
    }
}
