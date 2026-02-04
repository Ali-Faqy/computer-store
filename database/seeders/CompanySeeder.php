<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            ['name' => 'Apple', 'slug' => 'apple'],
            ['name' => 'Dell', 'slug' => 'dell'],
            ['name' => 'Samsung', 'slug' => 'samsung'],
            ['name' => 'Logitech', 'slug' => 'logitech'],
        ];

        foreach ($companies as $company) {
            Company::create($company);
        }
    }
}
