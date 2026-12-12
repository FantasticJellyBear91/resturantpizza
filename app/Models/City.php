<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

//use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    protected $fillable = ['title'];
    public  function branches(): HasMany {

        return $this->hasMany(Branch::class);
    }
    public function customers(): HasMany {
        return $this->hasMany(Customer::class);
    }
}
