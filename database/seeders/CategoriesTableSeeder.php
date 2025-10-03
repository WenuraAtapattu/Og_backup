<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Cardio Equipment',
                'slug' => 'cardio-equipment',
                'description' => 'Treadmills, ellipticals, exercise bikes, and other cardiovascular training equipment.',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'Strength Training',
                'slug' => 'strength-training',
                'description' => 'Weights, benches, racks, and other strength training equipment.',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'Functional Training',
                'slug' => 'functional-training',
                'description' => 'Kettlebells, battle ropes, resistance bands, and other functional training equipment.',
                'is_active' => true,
                'order' => 3,
            ],
            [
                'name' => 'Yoga & Pilates',
                'slug' => 'yoga-pilates',
                'description' => 'Yoga mats, blocks, straps, and other yoga and pilates equipment.',
                'is_active' => true,
                'order' => 4,
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'description' => 'Gloves, belts, straps, and other fitness accessories.',
                'is_active' => true,
                'order' => 5,
            ],
            [
                'name' => 'Recovery',
                'slug' => 'recovery',
                'description' => 'Foam rollers, massage guns, and other recovery equipment.',
                'is_active' => true,
                'order' => 6,
            ],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
