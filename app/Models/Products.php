<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    function suppliers()
    {
        return $this->belongsToMany(Suppliers::class, 'product_supplier');
    }

    function purchases()
    {
        return $this->hasMany(Purchases::class);
    }

    function inventory()
    {
        return $this->hasOne(Inventory::class);
    }

    function orders()
    {
        return $this->hasMany(Orders::class);
    }
}
