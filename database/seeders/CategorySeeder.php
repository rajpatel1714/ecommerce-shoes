<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing categories to ensure a fresh start
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        \App\Models\Category::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $categories = [
            'Men' => ['Running', 'Lifestyle', 'Basketball', 'Training'],
            'Women' => ['Running', 'Lifestyle', 'Training', 'Sandals'],
            'Kids' => ['Running', 'Lifestyle', 'Training', 'Casual'],
        ];

        foreach ($categories as $parentName => $subCategories) {
            $parent = Category::create([
                'name' => $parentName,
                'slug' => Str::slug($parentName),
            ]);

            foreach ($subCategories as $subCategory) {
                // Unique slug per parent/child combination
                $slug = Str::slug($parentName . '-' . $subCategory);
                Category::create([
                    'name' => $subCategory,
                    'slug' => $slug,
                    'parent_id' => $parent->id,
                ]);
            }
        }
    }
}
