<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi massal (Category::create([...])).
     * Tanpa ini, Laravel menolak dengan MassAssignmentException.
     */
    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    /**
     * Relasi: satu kategori punya banyak mobil.
     * Kategori tidak bisa dihapus selama mobilnya masih ada (FK restrict).
     */
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }
}
