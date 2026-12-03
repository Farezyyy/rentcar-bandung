<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RentalController extends Controller
{
    /**
     * Riwayat rental milik user yang sedang login.
     * Filter user_id di query, bukan di view — user lain tidak boleh terlihat sama sekali.
     */
    public function index(): View
    {
        $rental = Rental::with('car.category', 'payment')
            ->where('user_id', auth()->id())
            ->orderByDesc('id')
            ->paginate(10);

        return view('user.rentals.index', ['rental' => $rental]);
    }

    /**
     * Form booking untuk satu mobil (hanya untuk user yang login,
     * karena route-nya ada di grup middleware 'auth').
     */
    public function create(Car $car): View|RedirectResponse
    {
        if ($car->status === 'perawatan') {
            return redirect()
                ->route('cars.show', $car)
                ->with('error', 'Mobil ini sedang dalam perawatan, belum bisa disewa.');
        }

        // Tanggal yang sudah dipakai, ditampilkan supaya user tidak menebak-nebak.
        $jadwalTerpakai = Rental::where('car_id', $car->id)
            ->whereIn('status', Rental::STATUS_AKTIF)
            ->orderBy('tanggal_mulai')
            ->get(['tanggal_mulai', 'tanggal_selesai']);

        return view('user.rentals.create', [
            'mobil' => $car,
            'jadwalTerpakai' => $jadwalTerpakai,
        ]);
    }

    /**
     * Simpan booking. Semua hitungan uang dan hari dilakukan di server,
     * apa pun yang ditampilkan JavaScript hanya perkiraan.
     */
    public function store(Request $request, Car $car): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date' => 'Tanggal mulai tidak valid.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.date' => 'Tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ]);

        if ($car->status === 'perawatan') {
            throw ValidationException::withMessages([
                'tanggal_mulai' => 'Mobil ini sedang dalam perawatan, belum bisa disewa.',
            ]);
        }

        $mulai = Carbon::parse($data['tanggal_mulai'])->startOfDay();
        $selesai = Carbon::parse($data['tanggal_selesai'])->startOfDay();

        $rental = DB::transaction(function () use ($car, $mulai, $selesai, $data) {
            // Kunci baris mobil selama transaksi. Tanpa ini, dua orang yang menekan
            // "Simpan" pada detik yang sama bisa sama-sama lolos cek bentrok.
            Car::whereKey($car->id)->lockForUpdate()->first();

            $bentrok = Rental::bentrok(
                $car->id,
                $mulai->toDateString(),
                $selesai->toDateString()
            )->exists();

            if ($bentrok) {
                throw ValidationException::withMessages([
                    'tanggal_mulai' => 'Mobil sudah disewa pada tanggal tersebut. Pilih tanggal lain.',
                ]);
            }

            // Inklusif: 1 Agustus s/d 3 Agustus = 2 + 1 = 3 hari.
            $totalHari = (int) $mulai->diffInDays($selesai) + 1;
            $totalHarga = $totalHari * $car->harga_per_hari;

            return Rental::create([
                'user_id' => auth()->id(),
                'car_id' => $car->id,
                'tanggal_mulai' => $mulai,
                'tanggal_selesai' => $selesai,
                'total_hari' => $totalHari,
                'total_harga' => $totalHarga,
                'status' => 'menunggu',
                'catatan' => $data['catatan'] ?? null,
            ]);
        });

        return redirect()
            ->route('user.rentals.show', $rental)
            ->with('success', 'Booking berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    /**
     * Detail satu booking milik user yang sedang login.
     * Otorisasi dicek di server, bukan dengan menyembunyikan menu.
     */
    public function show(Rental $rental): View
    {
        abort_if($rental->user_id !== auth()->id(), 403);

        $rental->load('car.category', 'payment');

        return view('user.rentals.show', ['rental' => $rental]);
    }

    /**
     * User membatalkan booking miliknya sendiri, hanya selama masih 'menunggu'.
     */
    public function batalkan(Rental $rental): RedirectResponse
    {
        abort_if($rental->user_id !== auth()->id(), 403);

        if ($rental->status !== 'menunggu') {
            return back()->with('error', 'Booking dengan status "'.$rental->status.'" tidak bisa dibatalkan sendiri.');
        }

        $rental->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
