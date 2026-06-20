<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class extraDataSeed extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | BANNERS
        |--------------------------------------------------------------------------
        */
        DB::table('banners')->insert([
            [
                'image' => 'uploads/banners/home.jpg',
                'banner_type' => 'home_banner',
                'title' => 'Welcome to Our Apartments',
                'short_description' => 'Best apartments for your stay',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'uploads/banners/about.jpg',
                'banner_type' => 'about_us',
                'title' => 'About Us',
                'short_description' => 'Learn more about us',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | AMENITIES CATEGORIES
        |--------------------------------------------------------------------------
        */
        DB::table('amenities_categories')->insert([
            [
                'name' => 'General',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kitchen',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bathroom',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | AMENITIES FEATURES
        |--------------------------------------------------------------------------
        */
        DB::table('amenities_features')->insert([
            [
                'name' => 'Free WiFi',
                'category_id' => 1,
                'icon' => 'wifi',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Air Conditioner',
                'category_id' => 1,
                'icon' => 'ac',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Microwave',
                'category_id' => 2,
                'icon' => 'microwave',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | APARTMENTS
        |--------------------------------------------------------------------------
        */
        DB::table('apartments')->insert([
            [
                'name' => 'Luxury Sea View Apartment',
                'short_description' => 'Sea facing luxury apartment',
                'description' => 'A beautiful luxury apartment with modern facilities.',
                'price_per_night' => 120.00,
                'max_guests' => 4,
                'bedrooms' => 2,
                'bathrooms' => 2.0,
                'square_feet' => 1200,
                'min_stay' => 1,
                'status' => 'active',
                'is_featured' => 'featured',
                'latitude' => '22.7010',
                'longitude' => '90.3535',
                'full_address' => 'Barishal, Bangladesh',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | APARTMENT GALLERIES
        |--------------------------------------------------------------------------
        */
        DB::table('apartment_galleries')->insert([
            [
                'apartment_id' => 1,
                'image' => 'uploads/apartments/apartment1_1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'apartment_id' => 1,
                'image' => 'uploads/apartments/apartment1_2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | APARTMENT AMENITIES
        |--------------------------------------------------------------------------
        */
        DB::table('apartment_amenities')->insert([
            [
                'apartment_id' => 1,
                'amenity_id' => 1,
                'amenities_category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'apartment_id' => 1,
                'amenity_id' => 2,
                'amenities_category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
