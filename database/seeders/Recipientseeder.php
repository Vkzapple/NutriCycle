<?php

namespace Database\Seeders;

use App\Models\Recipient;
use Illuminate\Database\Seeder;

class RecipientSeeder extends Seeder
{
    public function run(): void
    {
        $recipients = [
            [
                'name'            => 'Panti Asuhan Al-Hikmah',
                'pic_name'        => 'Ustadz Rahman',
                'phone'           => '081111222233',
                'email'           => 'panti.alhikmah@email.com',
                'address'         => 'Jl. Mangga Besar No. 10, Jakarta Barat',
                'latitude'        => -6.2050,
                'longitude'       => 106.8200,
                'jenis_penerima'  => 'Panti Asuhan',
                'urgensi_penerima'=> 5,
                'kapasitas'       => 4,
                'jumlah_penerima' => 75,
                'catatan'         => '75 anak asuh, butuh makan 3x sehari',
                'status'          => 'aktif',
            ],
            [
                'name'            => 'Komunitas Lansia RW 05 Menteng',
                'pic_name'        => 'Ibu Hartati',
                'phone'           => '082222333344',
                'email'           => 'lansia.rw05@email.com',
                'address'         => 'Jl. Menteng Dalam No. 22, Jakarta Pusat',
                'latitude'        => -6.1950,
                'longitude'       => 106.8120,
                'jenis_penerima'  => 'Komunitas',
                'urgensi_penerima'=> 4,
                'kapasitas'       => 3,
                'jumlah_penerima' => 40,
                'catatan'         => 'Lansia tidak mampu, aktif setiap hari',
                'status'          => 'aktif',
            ],
            [
                'name'            => 'Rumah Singgah Harapan Bangsa',
                'pic_name'        => 'Pak Faisal',
                'phone'           => '083333444455',
                'email'           => 'rumahsinggah.harapan@email.com',
                'address'         => 'Jl. Kramat Raya No. 55, Jakarta Pusat',
                'latitude'        => -6.2100,
                'longitude'       => 106.8220,
                'jenis_penerima'  => 'Rumah Singgah',
                'urgensi_penerima'=> 5,
                'kapasitas'       => 5,
                'jumlah_penerima' => 120,
                'catatan'         => 'Kapasitas besar, bisa terima berbagai jenis makanan',
                'status'          => 'aktif',
            ],
            [
                'name'            => 'Masjid Baiturrahman',
                'pic_name'        => 'Ketua DKM Pak Hasan',
                'phone'           => '084444555566',
                'email'           => 'masjid.baiturrahman@email.com',
                'address'         => 'Jl. Matraman No. 8, Jakarta Timur',
                'latitude'        => -6.1980,
                'longitude'       => 106.8150,
                'jenis_penerima'  => 'Masjid/Mushola',
                'urgensi_penerima'=> 3,
                'kapasitas'       => 4,
                'jumlah_penerima' => 200,
                'catatan'         => 'Distribusi via program Jumat berkah & buka puasa',
                'status'          => 'aktif',
            ],
            [
                'name'            => 'Posyandu Melati Indah',
                'pic_name'        => 'Bidan Yuli',
                'phone'           => '085555666677',
                'email'           => 'posyandu.melati@email.com',
                'address'         => 'Jl. Cempaka Putih No. 3, Jakarta Pusat',
                'latitude'        => -6.1900,
                'longitude'       => 106.8650,
                'jenis_penerima'  => 'Posyandu',
                'urgensi_penerima'=> 4,
                'kapasitas'       => 2,
                'jumlah_penerima' => 50,
                'catatan'         => 'Balita & ibu hamil, prioritas makanan bergizi',
                'status'          => 'aktif',
            ],
        ];

        foreach ($recipients as $data) {
            Recipient::firstOrCreate(['email' => $data['email']], $data);
        }
    }
}