<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $brands = Brand::all();
        $categories = Category::whereNotNull('parent_id')->get();

        foreach ($brands as $brand) {
            foreach ($categories->random(2) as $category) {
                Product::factory()
                    ->count(3)
                    ->create([
                        'brand_id' => $brand->id,
                        'category_id' => $category->id,
                    ])
                    ->each(function ($product) {
                        // Create variants for each product
                        \App\Models\ProductVariant::factory()->count(5)->create([
                            'product_id' => $product->id,
                        ]);

                        // Create images for each product
                        \App\Models\ProductImage::factory()->create([
                            'product_id' => $product->id,
                            'is_primary' => true,
                        ]);

                        \App\Models\ProductImage::factory()->count(2)->create([
                            'product_id' => $product->id,
                            'is_primary' => false,
                        ]);
                    });
            }
        }
    }
}
