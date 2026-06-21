<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suppliers extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'contact_info',
        'address',
    ];

    function products()
    {
        return $this->belongsToMany(Products::class, 'product_supplier', 'supplier_id', 'product_id');
    }

    function purchases()
    {
        return $this->hasMany(Purchases::class);
    }
}
