<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Informática', 'Hogar', 'Deportes', 'Libros', 'Moda'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
