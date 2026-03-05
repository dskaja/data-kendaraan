<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            
            // Kolom untuk filter
            $table->enum('satuan_type', ['polres', 'polsek']);
            $table->enum('kategori_roda', ['r2', 'r4', 'r6']);
            
            // Kolom yang sudah ada
            $table->string('foto')->nullable();
            $table->string('satfung');
            $table->string('merek');
            $table->string('type');
            $table->string('tahun', 4);
            $table->string('no_mesin');
            $table->string('no_rangka');
            $table->string('warna');
            $table->string('bahan_bakar');
            $table->enum('kondisi', ['BB', 'RR', 'RB']);
            
            // Kolom yang diubah jadi nullable
            $table->string('no_polisi')->nullable()->unique();
            $table->string('nup')->nullable();
            $table->string('nama_pengguna')->nullable();
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vehicles');
    }
};