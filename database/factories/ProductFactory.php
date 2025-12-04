<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'sku' => strtoupper(Str::random(10)),
            'name' => $this->faker->word(),
            'price' => $this->faker->randomFloat(2, 1, 999),
            'quantity' => $this->faker->numberBetween(1, 100),

            // Assign valid category and supplier
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'supplier_id' => Supplier::inRandomOrder()->first()->id ?? Supplier::factory(),
        ];
    }
}
