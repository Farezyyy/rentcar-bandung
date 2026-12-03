<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RentalController extends Controller
{
    /**
     * Daftar semua rental + filter status + pencarian nama penyewa / mobil.
     * Admin tidak membuat rental dari sini — booking datang dari pelanggan.
     */
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), Rental::STATUS, true)
            ? $request->query('status')
            : null;

        $kata = trim((string) $request->query('q'));

        $rental = Rental::with('user', 'car')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($kata, function ($q) use ($kata) {
                $q->where(function ($sub) use ($kata) {
                    $sub->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$kata}%"))
                        ->orWhereHas('car', function ($c) use ($kata) {
                            $c->where('nama', 'like', "%{$kata}%")
                                ->orWhere('merek', 'like', "%{$kata}%")
                                ->orWhere('plat_nomor', 'like', "%{$kata}%");
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.rentals.index', [
            'rental' => $rental,
            'filterStatus' => $status,
            'kata' => $kata,
        ]);
    }

    public function show(Rental $rental): View
    {
        $rental->load('user', 'car.category', 'payment');

        return view('admin.rentals.show', ['rental' => $rental]);
    }

    public function edit(Rental $rental): View
    {
        $rental->load('user', 'car.category');

        return view('admin.rentals.edit', ['rental' => $rental]);
    }

    /**
     * Ubah tanggal/catatan/status. Tiga hal yang dijaga di sini:
     * 1. tanggal baru tidak boleh bentrok dengan rental lain pada mobil yang sama;
     * 2. total hari & total harga dihitung ulang dari tanggal baru;
     * 3. status hanya boleh pindah sesuai STATE machine (Rental::TRANSISI).
     */
    public function update(Request $request, Rental $rental): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['required', Rule::in(Rental::STATUS)],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak dikenali.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $bentrok = Rental::bentrok(
            $rental->car_id,
            $data['tanggal_mulai'],
            $data['tanggal_selesai'],
            $rental->id // abaikan rental ini sendiri
        )->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'tanggal_mulai' => 'Tanggal ini bentrok dengan rental lain untuk mobil yang sama.',
            ]);
        }

        if ($data['status'] !== $rental->status && ! in_array($data['status'], $rental->statusBerikutnya(), true)) {
            throw ValidationException::withMessages([
                'status' => 'Status tidak bisa diubah dari "'.$rental->status.'" ke "'.$data['status'].'".',
            ]);
        }

        $mulai = Carbon::parse($data['tanggal_mulai'])->startOfDay();
        $selesai = Carbon::parse($data['tanggal_selesai'])->startOfDay();
        $totalHari = (int) $mulai->diffInDays($selesai) + 1;

        $rental->update([
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'total_hari' => $totalHari,
            'total_harga' => $totalHari * $rental->car->harga_per_hari,
            'status' => $data['status'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        return redirect()
            ->route('admin.rentals.show', $rental)
            ->with('success', 'Rental #'.$rental->id.' berhasil diperbarui.');
    }

    /**
     * Aksi cepat ubah status dari tabel/detail (tanpa mengubah tanggal).
     */
    public function ubahStatus(Request $request, Rental $rental): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Rental::STATUS)],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak dikenali.',
        ]);

        if (! in_array($data['status'], $rental->statusBerikutnya(), true)) {
            return back()->with('error', 'Status tidak bisa diubah dari "'.$rental->status.'" ke "'.$data['status'].'".');
        }

        $rental->update(['status' => $data['status']]);

        return back()->with('success', 'Status rental #'.$rental->id.' sekarang "'.$data['status'].'".');
    }

    public function destroy(Rental $rental): RedirectResponse
    {
        // Pembayaran ikut terhapus karena FK payments.rental_id memakai cascade.
        $id = $rental->id;
        $rental->delete();

        return redirect()
            ->route('admin.rentals.index')
            ->with('success', 'Rental #'.$id.' berhasil dihapus.');
    }
}
