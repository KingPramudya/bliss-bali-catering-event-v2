<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KunjunganPaket extends Model
{
    protected $table = 'kunjungan_paket';

    protected $fillable = [
        'paket_catering_id',
        'session_id',
        'waktu_kunjungan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_kunjungan' => 'datetime',
        ];
    }

    public function paketCatering(): BelongsTo
    {
        return $this->belongsTo(
            PaketCatering::class,
            'paket_catering_id'
        );
    }
}
