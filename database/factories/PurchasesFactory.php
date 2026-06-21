<?php

namespace Database\Factories;

use App\Models\Purchases;
use App\Models\Products;
use App\Models\Suppliers;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Purchases>
 */
class PurchasesFactory extends Factory
{
    public function definition(): array
    {
        $product = Products::query()->inRandomOrder()->first();

        // get suppliers linked to this product via pivot
        $supplierIds = $product
            ? $product->suppliers()->pluck('suppliers.id')->toArray()
            : [];

        $supplierId = !empty($supplierIds)
            ? fake()->randomElement($supplierIds)
            : Suppliers::query()->inRandomOrder()->value('id');

        $totalUnits = fake()->numberBetween(10, 500);
        $totalCost = fake()->randomFloat(2, 1000, 50000);
        $totalWeight = fake()->numberBetween(50, 2000);

        return [
            'product_id' => $product?->id ?? Products::factory(),
            'supplier_id' => $supplierId,

            'total_units' => $totalUnits,
            'total_cost' => $totalCost,
            'total_weight_kg' => $totalWeight,
        ];
    }
}
