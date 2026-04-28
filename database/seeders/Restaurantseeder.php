<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = [
            [
                'name'        => 'Restoran Padang Sederhana',
                'owner_name'  => 'Budi Santoso',
                'phone'       => '081234567890',
                'email'       => 'padang.sederhana@email.com',
                'address'     => 'Jl. Sudirman No. 12, Jakarta Pusat',
                'latitude'    => -6.2000,
                'longitude'   => 106.8166,
                'jenis_usaha' => 'Restoran',
                'status'      => 'aktif',
            ],
            [
                'name'        => 'Bakery Sunrise',
                'owner_name'  => 'Siti Aminah',
                'phone'       => '082345678901',
                'email'       => 'bakery.sunrise@email.com',
                'address'     => 'Jl. Thamrin No. 45, Jakarta Pusat',
                'latitude'    => -6.2010,
                'longitude'   => 106.8170,
                'jenis_usaha' => 'Bakery',
                'status'      => 'aktif',
            ],
            [
                'name'        => 'Warung Makan Ibu Sri',
                'owner_name'  => 'Sri Wahyuni',
                'phone'       => '083456789012',
                'email'       => 'warung.ibusri@email.com',
                'address'     => 'Jl. Kebon Sirih No. 7, Jakarta Pusat',
                'latitude'    => -6.2020,
                'longitude'   => 106.8180,
                'jenis_usaha' => 'Warung',
                'status'      => 'aktif',
            ],
            [
                'name'        => 'Kantin Perusahaan PT Maju',
                'owner_name'  => 'Agus Prasetyo',
                'phone'       => '084567890123',
                'email'       => 'kantin.ptmaju@email.com',
                'address'     => 'Jl. Gatot Subroto No. 88, Jakarta Selatan',
                'latitude'    => -6.2300,
                'longitude'   => 106.8200,
                'jenis_usaha' => 'Kantin',
                'status'      => 'aktif',
            ],
            [
                'name'        => 'Hotel Bintang Lima Catering',
                'owner_name'  => 'David Kusuma',
                'phone'       => '085678901234',
                'email'       => 'catering.bintanglima@email.com',
                'address'     => 'Jl. HR Rasuna Said No. 1, Jakarta Selatan',
                'latitude'    => -6.2250,
                'longitude'   => 106.8310,
                'jenis_usaha' => 'Catering',
                'status'      => 'aktif',
            ],
        ];

        foreach ($restaurants as $data) {
            Restaurant::firstOrCreate(['email' => $data['email']], $data);
        }
    }
}