<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $table = 'inventory';
    
    protected $fillable = [
        'product_id',
        'available_units',
        'avg_unit_cost',
    ];

    protected $casts = [
        'available_units' => 'integer',
        'avg_unit_cost' => 'decimal:2',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class);
    }
}
