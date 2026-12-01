<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = [
        'nama_kategori',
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

    // Satu kategori memiliki banyak paket catering
    public function paketCatering(): HasMany
    {
        return $this->hasMany(
            PaketCatering::class,
            'kategori_id'
        );
    }
}
