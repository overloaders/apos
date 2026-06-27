<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        return [
            'code' => 'PRD' . str_pad(fake()->unique()->numberBetween(1, 999999), 6, '0', STR_PAD_LEFT),
            'name' => $name,
            'slug' => Str::slug($name),
            'barcode' => fake()->unique()->ean13(),
            'category_id' => Category::factory(),
            'unit_id' => Unit::factory(),
            'cost_price' => fake()->numberBetween(1000, 50000),
            'selling_price' => fake()->numberBetween(5000, 100000),
            'member_price' => fake()->numberBetween(4000, 90000),
            'min_stock' => fake()->numberBetween(1, 20),
            'is_active' => true,
        ];
    }
}
