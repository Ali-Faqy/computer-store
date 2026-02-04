<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\SubCategory;
use App\Models\Company;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $macbooks = SubCategory::where('slug', 'macbooks')->first();
        $dell = SubCategory::where('slug', 'dell-laptops')->first();
        $iphones = SubCategory::where('slug', 'iphones')->first();
        $headphones = SubCategory::where('slug', 'headphones')->first();

        $apple = Company::where('slug', 'apple')->first();
        $dellCompany = Company::where('slug', 'dell')->first();
        $samsung = Company::where('slug', 'samsung')->first();
        $logitech = Company::where('slug', 'logitech')->first();

        $products = [
            ['sub_category_id'=>$macbooks->id, 'company_id'=>$apple->id, 'name'=>'MacBook Pro 16"', 'slug'=>'macbook-pro-16', 'price'=>2500, 'stock'=>10],
            ['sub_category_id'=>$dell->id, 'company_id'=>$dellCompany->id, 'name'=>'Dell XPS 13', 'slug'=>'dell-xps-13', 'price'=>1800, 'stock'=>15],
            ['sub_category_id'=>$iphones->id, 'company_id'=>$apple->id, 'name'=>'iPhone 14', 'slug'=>'iphone-14', 'price'=>1200, 'stock'=>20],
            ['sub_category_id'=>$headphones->id, 'company_id'=>$logitech->id, 'name'=>'Logitech Headphones', 'slug'=>'logitech-headphones', 'price'=>150, 'stock'=>30],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
