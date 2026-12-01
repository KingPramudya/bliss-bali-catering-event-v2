<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ItemMenu extends Model
{
    protected $table = 'item_menu';

    protected $fillable = [
        'nama_menu',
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

    // Relasi many-to-many dengan paket catering
    public function paketCatering(): BelongsToMany
    {
        return $this->belongsToMany(
            PaketCatering::class,
            'detail_paket',
            'item_menu_id',
            'paket_catering_id'
        );
    }
}
