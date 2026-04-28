<?php

namespace Database\Seeders;

use App\Models\FoodDonation;
use App\Models\Restaurant;
use Illuminate\Database\Seeder;

class FoodDonationSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = Restaurant::all()->keyBy('name');

        $donations = [
            [
                'restaurant'      => 'Restoran Padang Sederhana',
                'name'            => 'Nasi & Lauk Sisa Makan Siang',
                'jenis_makanan'   => 'Nasi & Lauk',
                'jumlah_makanan'  => 25.0,
                'waktu_kadaluarsa'=> 8,
                'expired_at'      => now()->addHours(8),
                'deskripsi'       => 'Nasi putih, rendang, sayur bayam. Masih layak konsumsi.',
                'status'          => 'tersedia',
            ],
            [
                'restaurant'      => 'Bakery Sunrise',
                'name'            => 'Roti & Kue Tidak Terjual',
                'jenis_makanan'   => 'Roti & Kue',
                'jumlah_makanan'  => 12.5,
                'waktu_kadaluarsa'=> 4,
                'expired_at'      => now()->addHours(4),
                'deskripsi'       => 'Roti tawar, croissant, bolu. Produksi hari ini.',
                'status'          => 'tersedia',
            ],
            [
                'restaurant'      => 'Warung Makan Ibu Sri',
                'name'            => 'Nasi Campur Sisa Sore',
                'jenis_makanan'   => 'Nasi Campur',
                'jumlah_makanan'  => 8.0,
                'waktu_kadaluarsa'=> 6,
                'expired_at'      => now()->addHours(6),
                'deskripsi'       => 'Nasi campur dengan berbagai lauk. Kondisi baik.',
                'status'          => 'tersedia',
            ],
            [
                'restaurant'      => 'Kantin Perusahaan PT Maju',
                'name'            => 'Box Makan Siang Tidak Terambil',
                'jenis_makanan'   => 'Nasi Box',
                'jumlah_makanan'  => 40.0,
                'waktu_kadaluarsa'=> 5,
                'expired_at'      => now()->addHours(5),
                'deskripsi'       => '80 box makan siang, tiap box ±500gr. Dikemas rapi.',
                'status'          => 'tersedia',
            ],
            [
                'restaurant'      => 'Hotel Bintang Lima Catering',
                'name'            => 'Sisa Katering Acara Wedding',
                'jenis_makanan'   => 'Prasmanan',
                'jumlah_makanan'  => 60.0,
                'waktu_kadaluarsa'=> 3,
                'expired_at'      => now()->addHours(3),
                'deskripsi'       => 'Nasi, opor ayam, rendang, sayur. Kualitas premium. SEGERA!',
                'status'          => 'tersedia',
            ],
        ];

        foreach ($donations as $data) {
            $restaurantName = $data['restaurant'];
            unset($data['restaurant']);

            $restaurant = $restaurants->get($restaurantName);
            if (!$restaurant) continue;

            FoodDonation::firstOrCreate(
                [
                    'restaurant_id' => $restaurant->id,
                    'name'          => $data['name'],
                ],
                array_merge($data, ['restaurant_id' => $restaurant->id])
            );
        }
    }
}