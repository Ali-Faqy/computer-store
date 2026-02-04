<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        Order::create([
            'user_id' => $user->id,
            'total_price' => 5000,
            'status' => 'pending',
        ]);
    }
}
