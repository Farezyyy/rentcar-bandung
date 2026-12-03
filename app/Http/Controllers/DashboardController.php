<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * URL /dashboard: satu pintu setelah login, lalu diteruskan ke area sesuai role.
     * Dipakai juga oleh redirect()->intended() supaya tujuan awalnya tidak hilang.
     */
    public function redirect(Request $request): RedirectResponse
    {
        return redirect()->route(
            $request->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard'
        );
    }

    /**
     * Dashboard admin: angka ringkas + 5 rental terbaru.
     * Semua angka diambil langsung dari database, tidak disimpan di kolom terpisah,
     * supaya tidak pernah berbeda dengan data sebenarnya.
     */
    public function admin(): View
    {
        // "Aktif" = sudah dikonfirmasi admin (dikonfirmasi/berjalan).
        // Rental berstatus menunggu belum dihitung karena masih bisa dibatalkan.
        $statusAktif = ['dikonfirmasi', 'berjalan'];

        return view('admin.dashboard', [
            'totalMobil' => Car::count(),
            'mobilTersedia' => Car::where('status', 'tersedia')->count(),
            'rentalAktif' => Rental::whereIn('status', $statusAktif)->count(),
            'pendapatan' => (int) Payment::where('status', 'diverifikasi')->sum('jumlah'),
            'pembayaranMenunggu' => Payment::where('status', 'menunggu')->count(),
            'rentalTerbaru' => Rental::with('user', 'car')->orderByDesc('id')->limit(5)->get(),
        ]);
    }

    public function user(): View
    {
        $userId = auth()->id();

        return view('user.dashboard', [
            'totalRental' => Rental::where('user_id', $userId)->count(),
            'rentalBerjalan' => Rental::where('user_id', $userId)
                ->whereIn('status', ['dikonfirmasi', 'berjalan'])
                ->count(),
            'totalPengeluaran' => (int) Payment::where('status', 'diverifikasi')
                ->whereHas('rental', fn ($q) => $q->where('user_id', $userId))
                ->sum('jumlah'),
        ]);
    }
}
