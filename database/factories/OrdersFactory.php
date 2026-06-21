<?php

namespace Database\Factories;

use App\Models\Customers;
use App\Models\Orders;
use App\Models\Products;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Orders>
 */
class OrdersFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $product = Products::query()->inRandomOrder()->first();
        $customer = Customers::query()->inRandomOrder()->first();

        $units = fake()->numberBetween(10,2000);
        $unitPrice = fake()->randomFloat(2, 800, 1200);
        return [
            'product_id' => $product?->id ?? Products::factory(),
            'customer_id' => $customer?->id ?? Customers::factory(),
            'units' => $units,
            'unit_price' => $unitPrice
        ];
    }
}
