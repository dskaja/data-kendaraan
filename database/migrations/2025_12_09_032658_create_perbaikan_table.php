<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perbaikan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->enum('kategori_kerusakan', ['Rusak Ringan', 'Rusak Berat']);
            $table->text('jenis_kerusakan');
            $table->text('deskripsi_detail')->nullable();
            $table->string('foto_kerusakan')->nullable();
            $table->date('tanggal_masuk');
            $table->string('bengkel_teknisi');
            $table->enum('status_perbaikan', ['Menunggu Perbaikan', 'Sedang Diperbaiki', 'Selesai Diperbaiki']);
            $table->decimal('estimasi_biaya', 15, 2)->nullable();
            $table->decimal('biaya_aktual', 15, 2)->nullable();
            $table->date('estimasi_selesai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->text('catatan_tambahan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perbaikan');
    }
};