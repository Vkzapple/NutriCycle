<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Restaurant;
use App\Models\Recipient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@nutricycle.id'],
            [
                'name'     => 'Admin NutriCycle',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        $restaurant = Restaurant::first();
        if ($restaurant) {
            User::firstOrCreate(
                ['email' => 'restoran@nutricycle.id'],
                [
                    'name'          => 'Demo Restoran',
                    'password'      => Hash::make('password'),
                    'role'          => 'restaurant',
                    'restaurant_id' => $restaurant->id,
                ]
            );
        }

        $recipient = Recipient::first();
        if ($recipient) {
            User::firstOrCreate(
                ['email' => 'penerima@nutricycle.id'],
                [
                    'name'         => 'Demo Penerima',
                    'password'     => Hash::make('password'),
                    'role'         => 'recipient',
                    'recipient_id' => $recipient->id,
                ]
            );
        }
    }
}