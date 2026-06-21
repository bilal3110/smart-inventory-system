<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    function suppliers()
    {
        return $this->belongsToMany(Suppliers::class, 'product_supplier', 'product_id', 'supplier_id');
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
