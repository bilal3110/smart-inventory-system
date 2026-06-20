<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSupplier extends Model
{
    protected $table = 'product_supplier';
    protected $fillable = [
        'product_id',
        'supplier_id',
    ];

    function product()
    {
        return $this->belongsTo(Products::class);
    }

    function supplier()
    {
        return $this->belongsTo(Suppliers::class);
    }
}
