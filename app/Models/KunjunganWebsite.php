<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KunjunganWebsite extends Model
{
    protected $table = 'kunjungan_website';

    protected $fillable = [
        'session_id',
        'halaman',
        'waktu_kunjungan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_kunjungan' => 'datetime',
        ];
    }
}
