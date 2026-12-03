<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    use HasFactory;

    /**
     * Daftar status yang sah. Dipakai di validasi dan di dropdown form,
     * jadi tidak ada salah ketik status di dua tempat berbeda.
     */
    public const STATUS = ['tersedia', 'disewa', 'perawatan'];

    protected $fillable = [
        'category_id',
        'merek',
        'nama',
        'plat_nomor',
        'tahun',
        'transmisi',
        'kapasitas',
        'harga_per_hari',
        'foto',
        'status',
    ];

    /**
     * Cast membuat nilai dari database otomatis bertipe benar di PHP.
     * harga_per_hari jadi integer, sehingga bisa langsung dihitung
     * tanpa (int) manual di controller.
     */
    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'kapasitas' => 'integer',
            'harga_per_hari' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Semua rental (riwayat + yang sedang berjalan) untuk mobil ini.
     */
    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    /**
     * Scope pencarian untuk admin: cocokkan merek, nama, atau plat nomor.
     * Kalau kata kunci kosong, query tidak diubah (when() akan melewatinya).
     */
    public function scopeCari($query, ?string $kata)
    {
        return $query->when($kata, function ($q) use ($kata) {
            $q->where(function ($sub) use ($kata) {
                $sub->where('merek', 'like', "%{$kata}%")
                    ->orWhere('nama', 'like', "%{$kata}%")
                    ->orWhere('plat_nomor', 'like', "%{$kata}%");
            });
        });
    }
}
