<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PurchasesFactory extends Seeder
{
    public function run(): void
    {
        $this->call(PurchasesSeeder::class);
    }
}
