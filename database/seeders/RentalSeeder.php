<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class RentalSeeder extends Seeder
{
    /**
     * Contoh rental + pembayaran. Tanggal dihitung relatif terhadap hari ini
     * supaya saat demo selalu ada yang "sedang berjalan" dan "akan datang".
     */
    public function run(): void
    {
        $today = Carbon::today();

        $data = [
            [
                'email' => 'budi@example.com',
                'plat' => 'D 1123 AB',
                'mulai' => $today->copy()->subDays(20),
                'selesai' => $today->copy()->subDays(17),
                'status' => 'selesai',
                'catatan' => 'Sewa untuk acara keluarga di Bandung.',
                'payment' => ['metode' => 'tunai', 'status' => 'diverifikasi', 'bayar' => $today->copy()->subDays(20)],
            ],
            [
                'email' => 'siti@example.com',
                'plat' => 'D 1802 OP',
                'mulai' => $today->copy()->subDays(2),
                'selesai' => $today->copy()->addDay(),
                'status' => 'berjalan',
                'catatan' => 'Dipakai untuk mobilitas kerja harian.',
                'payment' => ['metode' => 'transfer', 'status' => 'diverifikasi', 'bayar' => $today->copy()->subDays(2)],
            ],
            [
                'email' => 'budi@example.com',
                'plat' => 'D 1468 GH',
                'mulai' => $today->copy()->addDays(3),
                'selesai' => $today->copy()->addDays(5),
                'status' => 'dikonfirmasi',
                'catatan' => 'Rencana perjalanan ke Garut.',
                'payment' => ['metode' => 'transfer', 'status' => 'menunggu', 'bayar' => null],
            ],
            [
                'email' => 'siti@example.com',
                'plat' => 'D 1579 IJ',
                'mulai' => $today->copy()->addDays(7),
                'selesai' => $today->copy()->addDays(9),
                'status' => 'menunggu',
                'catatan' => 'Menunggu konfirmasi admin.',
                'payment' => null,
            ],
        ];

        foreach ($data as $row) {
            $user = User::where('email', $row['email'])->firstOrFail();
            $car = Car::where('plat_nomor', $row['plat'])->firstOrFail();

            $totalHari = (int) $row['mulai']->diffInDays($row['selesai']) + 1;

            $rental = Rental::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'car_id' => $car->id,
                    'tanggal_mulai' => $row['mulai']->toDateString(),
                ],
                [
                    'tanggal_selesai' => $row['selesai']->toDateString(),
                    'total_hari' => $totalHari,
                    'total_harga' => $totalHari * $car->harga_per_hari,
                    'status' => $row['status'],
                    'catatan' => $row['catatan'],
                ]
            );

            if ($row['payment'] !== null) {
                Payment::updateOrCreate(
                    ['rental_id' => $rental->id],
                    [
                        'metode' => $row['payment']['metode'],
                        'jumlah' => $rental->total_harga,
                        'status' => $row['payment']['status'],
                        'tanggal_bayar' => $row['payment']['bayar']?->toDateString(),
                        'bukti_transfer' => null,
                    ]
                );
            }
        }
    }
}
