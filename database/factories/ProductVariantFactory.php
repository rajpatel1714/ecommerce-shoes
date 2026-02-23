<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'size' => $this->faker->randomElement(['6', '7', '8', '9', '10', '11', '12']),
            'color' => $this->faker->safeColorName(),
            'sku' => strtoupper($this->faker->unique()->bothify('??-####-??')),
            'additional_price' => $this->faker->randomFloat(2, 0, 20),
            'stock_quantity' => $this->faker->numberBetween(0, 50),
        ];
    }
}
