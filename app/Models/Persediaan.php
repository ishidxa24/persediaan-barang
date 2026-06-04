<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Persediaan extends Model
{
    protected $fillable = [
        'tipe',
        'barang_id',
        'jumlah',
        'stok_akhir',
        'keterangan',
    ];

    // INI yang kurang — relasi ke master barang
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
