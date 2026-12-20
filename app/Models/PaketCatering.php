<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketCatering extends Model
{
    protected $table = 'paket_catering';

    protected $fillable = [
        'kategori_id',
        'nama_paket',
        'deskripsi_singkat',
        'deskripsi',
        'foto',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    // Relasi ke kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Relasi ke item menu
    public function itemMenu(): BelongsToMany
    {
        return $this->belongsToMany(
            ItemMenu::class,
            'detail_paket',
            'paket_catering_id',
            'item_menu_id'
        );
    }

    // Relasi ke riwayat kunjungan paket
    public function kunjungan(): HasMany
    {
        return $this->hasMany(
            KunjunganPaket::class,
            'paket_catering_id'
        );
    }

    // Relasi ke detail pesanan
    public function detailPesanan(): HasMany
    {
        return $this->hasMany(
            DetailPesanan::class,
            'paket_catering_id'
        );
    }
}
