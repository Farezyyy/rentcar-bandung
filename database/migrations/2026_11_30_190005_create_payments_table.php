<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // unique: satu rental hanya punya satu pembayaran (relasi hasOne)
            $table->foreignId('rental_id')->unique()->constrained('rentals')->cascadeOnDelete();

            $table->string('metode', 10)->default('transfer');   // transfer | tunai
            $table->unsignedInteger('jumlah');
            $table->string('bukti_transfer')->nullable();         // path file, bukan URL
            $table->string('status', 12)->default('menunggu');    // menunggu | diverifikasi | ditolak
            $table->date('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
