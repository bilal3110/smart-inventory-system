<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Providers\InventoryService;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Orders extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'customer_id',
        'units',
        'unit_price',
        'status',
    ];

    protected $casts = [
        'units' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'profit' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $order): void {
            if ($order->status === 'completed') {
                $order->calculateTotalPrice();
                $order->calculateCostPrice();
                $order->calculateProfit();
            }
        });

        static::created(function (self $order): void {
            if ($order->status === 'completed') {
                InventoryService::HandleOrder($order);
            }
        });
    }

    public function calculateTotalPrice(): void
    {
        $this->total_price = (float) $this->units * (float) $this->unit_price;
    }

    public function calculateCostPrice(): void
    {
        $inventory = Inventory::where('product_id', $this->product_id)->first();

        $this->cost_price = $inventory ? (float) $inventory->avg_unit_cost * (float) $this->units : 0;
    }

    public function calculateProfit(): void
    {
        $this->profit = (float) $this->total_price - (float) $this->cost_price;
    }

    public function product()
    {
        return $this->belongsTo(Products::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customers::class);
    }
}
