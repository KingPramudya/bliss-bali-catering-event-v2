<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomentarPelanggan extends Model
{
    protected $table = 'komentar_pelanggan';

    protected $fillable = [
        'nama_pelanggan',
        'isi_komentar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }
}
