<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'satuan_type',
        'kategori_roda',
        'foto',
        'satfung',
        'merek',
        'type',
        'tahun',
        'no_mesin',
        'no_rangka',
        'warna',
        'bahan_bakar',
        'kondisi',
        'no_polisi',
        'nup',
        'nama_pengguna'
    ];

    // Scope untuk kondisi
    public function scopeKondisiBaik($query)
    {
        return $query->where('kondisi', 'BB');
    }

    public function scopeRusakRingan($query)
    {
        return $query->where('kondisi', 'RR');
    }

    public function scopeRusakBerat($query)
    {
        return $query->where('kondisi', 'RB');
    }
}