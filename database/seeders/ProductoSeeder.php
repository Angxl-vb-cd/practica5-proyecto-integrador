<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        Producto::create([
            'nombre' => 'Laptop Gamer',
            'descripcion' => 'AMD Ryzen 7, 16GB RAM, 512GB SSD',
            'precio' => 18999.99,
            'stock' => 10
        ]);

        Producto::create([
            'nombre' => 'Mouse Inalámbrico',
            'descripcion' => 'Mouse ergonómico con batería recargable',
            'precio' => 450.00,
            'stock' => 25
        ]);
    }
}