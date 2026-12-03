<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil id kategori sekali, lalu dipakai untuk semua baris.
        $categoryId = Category::pluck('id', 'nama');

        $cars = [
            ['MPV', 'Toyota', 'Avanza', 'D 1123 AB', 2022, 'manual', 7, 350000, 'tersedia'],
            ['MPV', 'Honda', 'Mobilio', 'D 1245 CD', 2021, 'manual', 7, 330000, 'tersedia'],
            ['MPV', 'Suzuki', 'Ertiga', 'D 1357 EF', 2023, 'automatic', 7, 375000, 'tersedia'],
            ['MPV', 'Mitsubishi', 'Xpander', 'D 1468 GH', 2023, 'automatic', 7, 425000, 'disewa'],
            ['SUV', 'Toyota', 'Rush', 'D 1579 IJ', 2021, 'manual', 7, 400000, 'tersedia'],
            ['SUV', 'Honda', 'HR-V', 'D 1680 KL', 2022, 'automatic', 5, 450000, 'tersedia'],
            ['SUV', 'Mitsubishi', 'Pajero Sport', 'D 1791 MN', 2022, 'automatic', 7, 750000, 'perawatan'],
            ['City Car', 'Honda', 'Brio', 'D 1802 OP', 2022, 'automatic', 5, 275000, 'disewa'],
            ['City Car', 'Toyota', 'Agya', 'D 1913 QR', 2020, 'manual', 5, 200000, 'tersedia'],
            ['City Car', 'Suzuki', 'Ignis', 'D 2024 ST', 2021, 'manual', 5, 225000, 'tersedia'],
            ['Sedan', 'Toyota', 'Camry', 'D 2135 UV', 2021, 'automatic', 5, 800000, 'tersedia'],
            ['Sedan', 'Honda', 'Civic', 'D 2246 WX', 2020, 'automatic', 5, 650000, 'tersedia'],
            ['Sport', 'Ford', 'Mustang', 'D 2357 YZ', 2019, 'automatic', 4, 1500000, 'tersedia'],
        ];

        foreach ($cars as $car) {
            Car::updateOrCreate(
                ['plat_nomor' => $car[3]],
                [
                    'category_id' => $categoryId[$car[0]],
                    'merek' => $car[1],
                    'nama' => $car[2],
                    'tahun' => $car[4],
                    'transmisi' => $car[5],
                    'kapasitas' => $car[6],
                    'harga_per_hari' => $car[7],
                    'status' => $car[8],
                ]
            );
        }
    }
}
