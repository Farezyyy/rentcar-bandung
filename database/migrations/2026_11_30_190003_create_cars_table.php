<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();

            // restrictOnDelete: kategori yang masih dipakai mobil tidak boleh dihapus
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();

            $table->string('merek', 50);                 // Toyota, Honda, ...
            $table->string('nama', 80);                  // Avanza, Brio, ...
            $table->string('plat_nomor', 15)->unique();  // D 1123 AB
            $table->smallInteger('tahun');
            $table->string('transmisi', 10)->default('manual');
            $table->unsignedTinyInteger('kapasitas')->default(5);
            $table->unsignedInteger('harga_per_hari')->default(0); // rupiah / hari
            $table->string('foto')->nullable();          // path di storage
            $table->string('status', 15)->default('tersedia');
            $table->timestamps();

            $table->index('status'); // dipakai filter "mobil tersedia" di dashboard
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
