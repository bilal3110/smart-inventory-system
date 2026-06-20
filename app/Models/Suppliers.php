<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suppliers extends Model
{
    protected $fillable = [
        'name',
        'contact_info',
        'address',
    ];

    function products()
    {
        return $this->belongsToMany(Products::class, 'product_supplier');
    }

    function purchases()
    {
        return $this->hasMany(Purchases::class);
    }
}
