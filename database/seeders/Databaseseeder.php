<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RestaurantSeeder::class,
            RecipientSeeder::class,
            FoodDonationSeeder::class,
            UserSeeder::class,
        ]);
    }
}