<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    /** Status pembayaran yang sah. */
    public const STATUS = ['menunggu', 'diverifikasi', 'ditolak'];

    /** Warna badge Bootstrap per status, sama polanya dengan Rental::WARNA. */
    public const WARNA = [
        'menunggu' => 'warning',
        'diverifikasi' => 'success',
        'ditolak' => 'danger',
    ];

    protected $fillable = [
        'rental_id',
        'metode',
        'jumlah',
        'bukti_transfer',
        'status',
        'tanggal_bayar',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'tanggal_bayar' => 'date',
        ];
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }
}
