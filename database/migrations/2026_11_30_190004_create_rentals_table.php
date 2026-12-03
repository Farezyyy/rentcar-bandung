<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();

            // User dihapus -> riwayat sewanya ikut terhapus
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Mobil yang punya riwayat sewa tidak boleh dihapus
            $table->foreignId('car_id')->constrained('cars')->restrictOnDelete();

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedSmallInteger('total_hari');
            $table->unsignedInteger('total_harga');

            // menunggu | dikonfirmasi | berjalan | selesai | dibatalkan
            $table->string('status', 15)->default('menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();

            // Mempercepat query cek bentrok: WHERE car_id = ? AND status IN (...)
            $table->index(['car_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
