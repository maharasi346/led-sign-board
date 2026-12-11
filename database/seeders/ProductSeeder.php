<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Happy LED Sign',
                'slug' => 'happy-led-sign',
                'text_content' => 'HAPPY',
                'font_family' => 'Passport',
                'color' => '#ff3366',
                'size' => 'Regular',
                'base_price' => 1299,
                'image_url' => '/images/happy-sign.jpg',
                'is_bestseller' => true,
                'sold_count' => 543,
                'rating' => 4.9,
                'category' => 'Home Decor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Love Neon Sign',
                'slug' => 'love-neon-sign',
                'text_content' => 'LOVE',
                'font_family' => 'Classic',
                'color' => '#ff6b3d',
                'size' => 'Medium',
                'base_price' => 1499,
                'image_url' => '/images/love-sign.jpg',
                'is_bestseller' => true,
                'sold_count' => 892,
                'rating' => 4.8,
                'category' => 'Romantic',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Game On Sign',
                'slug' => 'game-on-sign',
                'text_content' => 'GAME ON',
                'font_family' => 'ROBO',
                'color' => '#00ff88',
                'size' => 'Large',
                'base_price' => 1799,
                'image_url' => '/images/game-sign.jpg',
                'is_bestseller' => false,
                'sold_count' => 234,
                'rating' => 4.7,
                'category' => 'Gaming',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Live Laugh Love',
                'slug' => 'live-laugh-love',
                'text_content' => 'LIVE LAUGH LOVE',
                'font_family' => 'Fancy',
                'color' => '#ffd700',
                'size' => 'Regular',
                'base_price' => 1599,
                'image_url' => '/images/live-sign.jpg',
                'is_bestseller' => true,
                'sold_count' => 678,
                'rating' => 4.9,
                'category' => 'Home Decor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Business Hours Sign',
                'slug' => 'business-hours',
                'text_content' => 'OPEN',
                'font_family' => 'Classy',
                'color' => '#00b4ff',
                'size' => 'Medium',
                'base_price' => 1899,
                'image_url' => '/images/business-sign.jpg',
                'is_bestseller' => false,
                'sold_count' => 156,
                'rating' => 4.6,
                'category' => 'Business',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('products')->insert($products);
    }
}