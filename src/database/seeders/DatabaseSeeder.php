<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Category::create(['name' => 'Electronica', 'description' => 'Gadgets']);
        \App\Models\Category::create(['name' => 'Ropa', 'description' => 'Moda']);

        \App\Models\Product::create(['name' => 'Movil', 'price' => 659, 'stock' => 78, 'category_id' => 1]);
        \App\Models\Product::create(['name' => 'Tablet', 'price' => 784, 'stock' => 53, 'category_id' => 1]);
        \App\Models\Product::create(['name' => 'Ordenador', 'price' => 1325, 'stock' => 23, 'category_id' => 1]);
        \App\Models\Product::create(['name' => 'Camiseta', 'price'=> 25, 'stock' => 200, 'category_id' => 2]);
        \App\Models\Product::create(['name' => 'Pantalones', 'price'=> 19, 'stock' => 140, 'category_id' => 2]);
    }
}
