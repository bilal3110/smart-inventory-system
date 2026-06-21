<?php

namespace App\Models;

use App\Providers\InventoryService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchases extends Model
{
    use HasFactory;
    protected $casts = [
        'total_weight_kg' => 'integer',
        'total_units' => 'integer',
        'total_cost' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'kg_per_unit' => 'decimal:2',
    ];

    protected $fillable = [
        'product_id',
        'supplier_id',
        'total_weight_kg',
        'total_units',
        'total_cost',
        'unit_cost',
        'kg_per_unit',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $purchase): void {
            $purchase->calculateUnitCost();
            $purchase->calculateKgPerUnit();
        });

        static::created(function (self $purchase): void {
            InventoryService::HandlePurchase($purchase);
        });
    }

    public function calculateUnitCost(): void
    {
        $totalUnits = (int) $this->total_units;

        $this->unit_cost = $totalUnits > 0
            ? (float) $this->total_cost / $totalUnits
            : 0;
    }

    public function calculateKgPerUnit(): void
    {
        $totalUnits = (int) $this->total_units;

        $this->kg_per_unit = $totalUnits > 0
            ? (float) $this->total_weight_kg / $totalUnits
            : 0;
    }

    public function product()
    {
        return $this->belongsTo(Products::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Suppliers::class);
    }
}
