<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Daftar pembayaran + filter status. Admin memeriksa bukti transfer di sini.
     */
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), Payment::STATUS, true)
            ? $request->query('status')
            : null;

        $payment = Payment::with('rental.user', 'rental.car')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', [
            'payment' => $payment,
            'filterStatus' => $status,
        ]);
    }

    /**
     * Verifikasi pembayaran. Status rental ikut naik dari menunggu -> dikonfirmasi,
     * karena admin sudah menerima uangnya. Dua perubahan ini satu transaksi:
     * kalau salah satu gagal, keduanya dibatalkan.
     */
    public function verifikasi(Payment $payment): RedirectResponse
    {
        if ($payment->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah berstatus "'.$payment->status.'".');
        }

        DB::transaction(function () use ($payment) {
            $payment->update(['status' => 'diverifikasi']);

            if ($payment->rental->status === 'menunggu') {
                $payment->rental->update(['status' => 'dikonfirmasi']);
            }
        });

        return back()->with('success', 'Pembayaran rental #'.$payment->rental_id.' diverifikasi dan rental dikonfirmasi.');
    }

    /**
     * Tolak pembayaran (misal bukti tidak jelas atau nominal tidak sesuai).
     * Rental tidak otomatis dibatalkan supaya penyewa masih bisa unggah ulang.
     */
    public function tolak(Payment $payment): RedirectResponse
    {
        if ($payment->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah berstatus "'.$payment->status.'".');
        }

        if ($payment->rental->status === 'dibatalkan') {
            return back()->with('error', 'Rental #'.$payment->rental_id.' sudah dibatalkan, pembayaran tidak perlu ditolak.');
        }

        $payment->update(['status' => 'ditolak']);

        return back()->with('success', 'Pembayaran rental #'.$payment->rental_id.' ditolak. Penyewa bisa unggah ulang bukti.');
    }
}
