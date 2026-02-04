<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Laptops', 'slug' => 'laptops'],
            ['name' => 'Phones', 'slug' => 'phones'],
            ['name' => 'Accessories', 'slug' => 'accessories'],
            ['name' => 'Computers', 'slug' => 'computers'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
