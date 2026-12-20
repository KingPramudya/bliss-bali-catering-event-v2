<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'user_id',
        'kode_pesanan',
        'nama_pelanggan',
        'no_whatsapp',
        'jenis_acara',
        'tanggal_acara',
        'waktu_acara',
        'jumlah_tamu',
        'lokasi_acara',
        'catatan',
        'total_harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
            'jumlah_tamu' => 'integer',
            'total_harga' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }
}
