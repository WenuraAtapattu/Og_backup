<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get category IDs
        $cardioId = Category::where('slug', 'cardio-equipment')->first()->id;
        $strengthId = Category::where('slug', 'strength-training')->first()->id;
        $functionalId = Category::where('slug', 'functional-training')->first()->id;
        $yogaId = Category::where('slug', 'yoga-pilates')->first()->id;
        $accessoriesId = Category::where('slug', 'accessories')->first()->id;
        $recoveryId = Category::where('slug', 'recovery')->first()->id;

        $products = [
            // Cardio Equipment
            [
                'name' => 'ProForm Treadmill 2000',
                'slug' => 'proform-treadmill-2000',
                'description' => 'High-performance treadmill with 10" touchscreen, 4.0 CHP motor, and 0-12% incline.',
                'price' => 1999.99,
                'sale_price' => 1799.99,
                'stock_quantity' => 25,
                'sku' => 'TREAD-2000',
                'image' => 'https://via.placeholder.com/500x500?text=ProForm+Treadmill+2000',
                'is_featured' => true,
                'is_active' => true,
                'category_id' => $cardioId,
            ],
            [
                'name' => 'NordicTrack Bike',
                'slug' => 'nordictrack-bike',
                'description' => 'Indoor cycling bike with 22" touchscreen and automatic resistance control.',
                'price' => 1499.99,
                'stock_quantity' => 15,
                'sku' => 'BIKE-NT100',
                'image' => 'https://via.placeholder.com/500x500?text=NordicTrack+Bike',
                'is_featured' => true,
                'is_active' => true,
                'category_id' => $cardioId,
            ],

            // Strength Training
            [
                'name' => '300 lb Olympic Weight Set',
                'slug' => 'olympic-weight-set-300lb',
                'description' => 'Complete 300 lb Olympic weight set with bar, plates, and collars.',
                'price' => 499.99,
                'stock_quantity' => 30,
                'sku' => 'WGT-300LB',
                'image' => 'https://via.placeholder.com/500x500?text=Olympic+Weight+Set',
                'is_featured' => true,
                'is_active' => true,
                'category_id' => $strengthId,
            ],
            [
                'name' => 'Adjustable Bench Press',
                'slug' => 'adjustable-bench-press',
                'description' => 'Heavy-duty adjustable bench for flat, incline, and decline exercises.',
                'price' => 299.99,
                'sale_price' => 249.99,
                'stock_quantity' => 20,
                'sku' => 'BENCH-ADJ',
                'image' => 'https://via.placeholder.com/500x500?text=Adjustable+Bench',
                'is_featured' => true,
                'is_active' => true,
                'category_id' => $strengthId,
            ],

            // Functional Training
            [
                'name' => 'Kettlebell Set (3-Piece)',
                'slug' => 'kettlebell-set-3pc',
                'description' => 'Set of 3 kettlebells (10lb, 20lb, 30lb) with neoprene coating.',
                'price' => 129.99,
                'stock_quantity' => 40,
                'sku' => 'KB-SET3',
                'image' => 'https://via.placeholder.com/500x500?text=Kettlebell+Set',
                'is_featured' => false,
                'is_active' => true,
                'category_id' => $functionalId,
            ],

            // Yoga & Pilates
            [
                'name' => 'Premium Yoga Mat',
                'slug' => 'premium-yoga-mat',
                'description' => 'Eco-friendly, non-slip yoga mat with carrying strap.',
                'price' => 59.99,
                'stock_quantity' => 100,
                'sku' => 'YOG-MAT1',
                'image' => 'https://via.placeholder.com/500x500?text=Premium+Yoga+Mat',
                'is_featured' => true,
                'is_active' => true,
                'category_id' => $yogaId,
            ],

            // Accessories
            [
                'name' => 'Fitness Tracker Watch',
                'slug' => 'fitness-tracker-watch',
                'description' => 'Smart fitness tracker with heart rate monitor and GPS.',
                'price' => 149.99,
                'stock_quantity' => 50,
                'sku' => 'FIT-TRACK1',
                'image' => 'https://via.placeholder.com/500x500?text=Fitness+Tracker',
                'is_featured' => false,
                'is_active' => true,
                'category_id' => $accessoriesId,
            ],

            // Recovery
            [
                'name' => 'Foam Roller Set',
                'slug' => 'foam-roller-set',
                'description' => '3-in-1 foam roller set with different densities for all recovery needs.',
                'price' => 79.99,
                'stock_quantity' => 35,
                'sku' => 'FOAM-SET1',
                'image' => 'https://via.placeholder.com/500x500?text=Foam+Roller+Set',
                'is_featured' => false,
                'is_active' => true,
                'category_id' => $recoveryId,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
