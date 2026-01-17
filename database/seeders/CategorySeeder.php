<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category; // Asegúrate de que el modelo exista

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Polos',
                'description' => 'Sección de polos y camisetas',
            ],
            [
                'name' => 'Pantalones',
                'description' => 'Sección de pantalones y jeans',
            ],
            [
                'name' => 'Accesorios',
                'description' => 'Gorras, mochilas y más',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}