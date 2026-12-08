<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = Str::title(fake()->words(3, true));
        $price = fake()->randomFloat(2, 19, 499);

        return [
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'name' => $name,
            'slug' => Str::slug($name . '-' . fake()->unique()->numberBetween(100, 9999)),
            'sku' => 'SKU-' . Str::upper(Str::random(8)),
            'short_description' => fake()->sentence(12),
            'description' => fake()->paragraphs(3, true),
            'price' => $price,
            'compare_at_price' => $price + fake()->randomFloat(2, 10, 80),
            'stock' => fake()->numberBetween(0, 120),
            'status' => 'active',
            'is_featured' => fake()->boolean(35),
            'seo' => ['title' => $name, 'description' => fake()->sentence(18)],
        ];
    }
}
