<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Esto llamará a tu seeder de productos de forma limpia
        $this->call(ProductoSeeder::class);
    }
}