<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Halaman pembayaran milik satu rental (user pemilik saja).
     */
    public function create(Rental $rental): View
    {
        abort_if($rental->user_id !== auth()->id(), 403);

        $rental->load('car.category', 'payment');

        return view('user.payments.create', ['rental' => $rental]);
    }

    /**
     * Simpan / perbarui pembayaran untuk satu rental.
     * Satu rental hanya punya satu pembayaran (kolom rental_id unique),
     * jadi kalau sudah ada dan statusnya ditolak, user boleh unggah ulang.
     */
    public function store(Request $request, Rental $rental): RedirectResponse
    {
        abort_if($rental->user_id !== auth()->id(), 403);

        $rental->load('payment');

        if (in_array($rental->status, ['dibatalkan', 'selesai'], true)) {
            return back()->with('error', 'Rental berstatus "'.$rental->status.'" tidak bisa dibayar.');
        }

        if ($rental->payment?->status === 'diverifikasi') {
            return back()->with('error', 'Pembayaran rental ini sudah diverifikasi admin.');
        }

        // Bukti wajib kalau metode transfer dan belum pernah ada bukti tersimpan.
        $wajibBukti = $request->input('metode') === 'transfer' && ! $rental->payment?->bukti_transfer;

        $data = $request->validate([
            'metode' => ['required', Rule::in(['transfer', 'tunai'])],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_bayar' => ['nullable', 'date', 'before_or_equal:today'],
            'bukti_transfer' => [
                $wajibBukti ? 'required' : 'nullable',
                'file',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'metode.required' => 'Metode pembayaran wajib dipilih.',
            'metode.in' => 'Metode harus transfer atau tunai.',
            'jumlah.required' => 'Jumlah bayar wajib diisi.',
            'jumlah.integer' => 'Jumlah bayar harus berupa angka.',
            'jumlah.min' => 'Jumlah bayar minimal Rp 1.',
            'tanggal_bayar.before_or_equal' => 'Tanggal bayar tidak boleh di masa depan.',
            'bukti_transfer.required' => 'Bukti transfer wajib diunggah untuk metode transfer.',
            'bukti_transfer.mimes' => 'Bukti harus berformat jpg, jpeg, atau png.',
            'bukti_transfer.max' => 'Ukuran bukti maksimal 2 MB.',
        ]);

        if ($request->hasFile('bukti_transfer')) {
            if ($rental->payment?->bukti_transfer) {
                Storage::disk('public')->delete($rental->payment->bukti_transfer);
            }

            $data['bukti_transfer'] = $request->file('bukti_transfer')->store('bukti', 'public');
        }

        $data['status'] = 'menunggu';
        $data['tanggal_bayar'] = $data['tanggal_bayar'] ?? now()->toDateString();

        Payment::updateOrCreate(['rental_id' => $rental->id], $data);

        return redirect()
            ->route('user.rentals.show', $rental)
            ->with('success', 'Pembayaran terkirim, menunggu verifikasi admin.');
    }
}
