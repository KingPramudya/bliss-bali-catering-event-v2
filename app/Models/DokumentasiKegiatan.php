<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumentasiKegiatan extends Model
{
    protected $table = 'dokumentasi_kegiatan';

    protected $fillable = [
        'judul',
        'deskripsi',
        'foto',
        'tanggal_kegiatan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'status' => 'boolean',
        ];
    }
}
