<?php

namespace Database\Seeders;

use App\Models\Customers;
use Database\Factories\CustomersFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customers::factory()->count(100)->create();
    }
}
