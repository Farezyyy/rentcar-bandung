<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama' => 'MPV', 'deskripsi' => 'Mobil keluarga 7 penumpang, kabin lega dan nyaman untuk perjalanan jauh.'],
            ['nama' => 'SUV', 'deskripsi' => 'Posisi duduk tinggi, kokoh untuk jalan menanjak dan medan kurang rata.'],
            ['nama' => 'City Car', 'deskripsi' => 'Mobil kecil dan hemat bahan bakar, mudah parkir di dalam kota.'],
            ['nama' => 'Sedan', 'deskripsi' => 'Kabin rendah dan senyap, nyaman untuk perjalanan dinas atau bandara.'],
            ['nama' => 'Sport', 'deskripsi' => 'Mesin bertenaga dan pengendaraan tajam, untuk pengalaman berkendara berbeda.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['nama' => $category['nama']],
                ['deskripsi' => $category['deskripsi']]
            );
        }
    }
}
