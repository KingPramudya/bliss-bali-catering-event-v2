<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalAcara extends Model
{
    protected $table = 'jadwal_acara';

    protected $fillable = [
        'nama_acara',
        'tanggal_acara',
        'waktu_acara',
        'lokasi',
        'keterangan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
        ];
    }
}
