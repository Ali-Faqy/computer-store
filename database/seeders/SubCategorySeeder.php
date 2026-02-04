<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubCategory;
use App\Models\Category;

class SubCategorySeeder extends Seeder
{
    public function run(): void
    {
        $laptops = Category::where('slug', 'laptops')->first();
        $phones = Category::where('slug', 'phones')->first();
        $accessories = Category::where('slug', 'accessories')->first();

        $subCategories = [
            ['category_id' => $laptops->id, 'name' => 'MacBooks', 'slug' => 'macbooks'],
            ['category_id' => $laptops->id, 'name' => 'Dell', 'slug' => 'dell-laptops'],
            ['category_id' => $phones->id, 'name' => 'iPhones', 'slug' => 'iphones'],
            ['category_id' => $phones->id, 'name' => 'Samsung', 'slug' => 'samsung-phones'],
            ['category_id' => $accessories->id, 'name' => 'Headphones', 'slug' => 'headphones'],
            ['category_id' => $accessories->id, 'name' => 'Keyboards', 'slug' => 'keyboards'],
        ];

        foreach ($subCategories as $sub) {
            SubCategory::create($sub);
        }
    }
}
