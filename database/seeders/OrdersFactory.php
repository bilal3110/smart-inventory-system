<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class OrdersFactory extends Seeder
{
    public function run(): void
    {
        $this->call(OrdersSeeder::class);
    }
}
