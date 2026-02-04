<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['Admin', 'User', 'Manager'];
        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }
    }
}
