<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Rental extends Model
{
    use HasFactory;

    /**
     * Status rental yang dianggap "masih memakai mobil".
     * Dipakai di scopeBentrok: rental selesai/dibatalkan tidak menghalangi tanggal.
     */
    public const STATUS_AKTIF = ['menunggu', 'dikonfirmasi', 'berjalan'];

    /** Semua status yang sah, urut sesuai alur. */
    public const STATUS = ['menunggu', 'dikonfirmasi', 'berjalan', 'selesai', 'dibatalkan'];

    /**
     * Aturan perpindahan status (state machine sederhana).
     * Kunci = status sekarang, isi array = status tujuan yang boleh.
     * Contoh: rental yang sudah selesai tidak bisa dibatalkan.
     */
    public const TRANSISI = [
        'menunggu' => ['dikonfirmasi', 'dibatalkan'],
        'dikonfirmasi' => ['berjalan', 'dibatalkan'],
        'berjalan' => ['selesai'],
        'selesai' => [],
        'dibatalkan' => [],
    ];

    /** Warna badge Bootstrap per status, dipakai di banyak view. */
    public const WARNA = [
        'menunggu' => 'warning',
        'dikonfirmasi' => 'info',
        'berjalan' => 'primary',
        'selesai' => 'success',
        'dibatalkan' => 'secondary',
    ];

    protected $fillable = [
        'user_id',
        'car_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'total_hari',
        'total_harga',
        'status',
        'catatan',
    ];

    /**
     * cast 'date' membuat tanggal_mulai otomatis jadi objek Carbon
     * saat dibaca, jadi bisa dipanggil ->format('d M Y') di Blade.
     */
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'total_hari' => 'integer',
            'total_harga' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Satu rental hanya boleh punya satu pembayaran.
     * Kolom rental_id di tabel payments dibuat unique untuk menjamin ini.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Cari rental milik mobil yang tanggalnya tumpang-tindih dengan rentang baru.
     *
     * Dua rentang [A,B] dan [C,D] bentrok bila A <= D DAN B >= C.
     * Karena total_hari dihitung inklusif, tanggal selesai juga masih "terpakai",
     * jadi dipakai <= dan >= (bukan < dan >).
     */
    public function scopeBentrok($query, int $carId, string $mulai, string $selesai, ?int $abaikanId = null)
    {
        return $query->where('car_id', $carId)
            ->whereIn('status', self::STATUS_AKTIF)
            ->where('tanggal_mulai', '<=', $selesai)
            ->where('tanggal_selesai', '>=', $mulai)
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId));
    }

    /** Status tujuan yang boleh diambil dari status sekarang. */
    public function statusBerikutnya(): array
    {
        return self::TRANSISI[$this->status] ?? [];
    }
}
