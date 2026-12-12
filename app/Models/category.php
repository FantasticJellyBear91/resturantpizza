<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class category extends Model
{
    protected $fillable=['title'];
    public  function menus(): HasMany {
        return $this->hasMany(Menu::class);
    }
}
