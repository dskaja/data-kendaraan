<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'nama_peminjam',
        'no_telp_peminjam',
        'created_by',
        'id_vehicle',
        'kendaraan',
        'waktu_pinjam',
        'waktu_kembali',
        'waktu_kembali_aktual',
        'keperluan',
        'tujuan',
        'status',
        'km_awal',
        'km_akhir',
        'catatan',
    ];

    protected $casts = [
        'waktu_pinjam' => 'datetime',
        'waktu_kembali' => 'datetime',
        'waktu_kembali_aktual' => 'datetime',
    ];

    // Relasi
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'id_vehicle');
    }

    // Accessor untuk kompatibilitas dengan kode lama
    public function getMerekAttribute()
    {
        if ($this->vehicle) {
            return $this->vehicle->merek;
        }
        // Jika menggunakan field kendaraan (text)
        return $this->kendaraan ?? '-';
    }

    public function getTypeAttribute()
    {
        if ($this->vehicle) {
            return $this->vehicle->type;
        }
        return '';
    }

    public function getNoPolisiAttribute()
    {
        if ($this->vehicle) {
            return $this->vehicle->no_polisi;
        }
        return '';
    }

    public function getWarnaAttribute()
    {
        if ($this->vehicle) {
            return $this->vehicle->warna;
        }
        return '-';
    }
}