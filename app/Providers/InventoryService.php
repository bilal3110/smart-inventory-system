<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Inventory;
use App\Models\Purchases;

class InventoryService extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }

    public static function HandleOrder($order): void
    {
        $inventory = Inventory::where('product_id', $order->product_id)->first();

        if (!$inventory) {
            return;
        }

        $inventory->available_units -= $order->units;

        if ($inventory->available_units < 0) {
            $inventory->available_units = 0;
        }

        $inventory->save();
    }

    public static function HandlePurchase(Purchases $purchase): void
    {
        $inventory = Inventory::firstOrCreate(
            ['product_id' => $purchase->product_id],
            ['available_units' => 0, 'avg_unit_cost' => 0]
        );

        $totalCost = $inventory->available_units * $inventory->avg_unit_cost;
        $newTotalCost = $totalCost + $purchase->total_cost;
        $newAvailableUnits = $inventory->available_units + $purchase->total_units;

        if ($newAvailableUnits > 0) {
            $inventory->avg_unit_cost = $newTotalCost / $newAvailableUnits;
        } else {
            $inventory->avg_unit_cost = 0;
        }

        $inventory->available_units = $newAvailableUnits;
        $inventory->save();
    }
}
