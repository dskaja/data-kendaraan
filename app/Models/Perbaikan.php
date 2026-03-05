<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perbaikan extends Model
{
    use HasFactory;

    protected $table = 'perbaikan';

    protected $fillable = [
        'vehicle_id', // GANTI DARI kendaraan_id
        'kategori_kerusakan',
        'jenis_kerusakan',
        'deskripsi_detail',
        'foto_kerusakan',
        'tanggal_masuk',
        'bengkel_teknisi',
        'status_perbaikan',
        'estimasi_biaya',
        'biaya_aktual',
        'estimasi_selesai',
        'tanggal_selesai',
        'catatan_tambahan',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'estimasi_selesai' => 'date',
        'tanggal_selesai' => 'date',
        'estimasi_biaya' => 'decimal:2',
        'biaya_aktual' => 'decimal:2',
    ];

    public function vehicle() // GANTI NAMA METHOD
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }
}