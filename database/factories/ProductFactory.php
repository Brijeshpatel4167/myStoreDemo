<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->words(3, true);

        return [
            'category_id' => Category::inRandomOrder()->first()->id,
            'brand_id' => Brand::inRandomOrder()->first()->id,
            'name' => $name,
            'slug' => Str::slug($name),
            'sku' => $this->faker->unique()->numberBetween(10000,99999),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->numberBetween(500,5000),
            'stock' => $this->faker->numberBetween(10,200),
            'thumbnail' => 'default.jpg'
        ];
    }
}