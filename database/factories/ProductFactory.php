<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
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
            'name' => $name,
            'slug' => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'description' => $this->faker->paragraphs(3, true),
            'base_price' => $this->faker->randomFloat(2, 20, 200),
            'image' => 'images/item-' . $this->faker->numberBetween(1, 16) . '.jpg',
            'stock' => $this->faker->numberBetween(10, 100),
            'brand_id' => Brand::factory(),
            'category_id' => Category::factory(),
            'is_active' => true,
        ];
    }
}
