<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@marketos.test'],
            [
                'name' => 'Market Admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
                'is_admin' => true,
            ]
        );

        User::factory(20)->create();
        Category::factory(10)->create();
        Brand::factory(8)->create();
        Product::factory(80)->create();

        User::query()->inRandomOrder()->take(10)->get()->each(function (User $user) {
            Order::query()->create([
                'user_id' => $user->id,
                'number' => 'ORD-' . strtoupper(fake()->bothify('####??##')),
                'status' => fake()->randomElement(['pending', 'processing', 'completed']),
                'payment_status' => fake()->randomElement(['paid', 'unpaid']),
                'payment_method' => fake()->randomElement(['stripe', 'paypal']),
                'shipping_method' => 'standard',
                'subtotal' => fake()->randomFloat(2, 40, 600),
                'discount_total' => fake()->randomFloat(2, 0, 50),
                'tax_total' => fake()->randomFloat(2, 2, 60),
                'shipping_total' => fake()->randomFloat(2, 5, 30),
                'grand_total' => fake()->randomFloat(2, 60, 700),
                'billing_address' => ['line_1' => fake()->streetAddress(), 'city' => fake()->city(), 'country' => 'US'],
                'shipping_address' => ['line_1' => fake()->streetAddress(), 'city' => fake()->city(), 'country' => 'US'],
            ]);
        });
    }
}
