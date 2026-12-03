<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Akun demo: 1 admin + 2 pelanggan.
     * Password sama untuk semuanya: "password" (hanya untuk demo kuliah).
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin RentCar',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'no_hp' => '081200000001',
                'alamat' => 'Jl. Merdeka No. 1, Bandung',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'role' => 'user',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Dago No. 12, Bandung',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@example.com',
                'role' => 'user',
                'no_hp' => '082198765432',
                'alamat' => 'Jl. Buah Batu No. 45, Bandung',
            ],
        ];

        foreach ($users as $user) {
            // updateOrCreate: aman dijalankan berulang, email tidak dobel
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role' => $user['role'],
                    'no_hp' => $user['no_hp'],
                    'alamat' => $user['alamat'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
