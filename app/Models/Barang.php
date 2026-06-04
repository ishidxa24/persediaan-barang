<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom di database untuk diisi secara otomatis
    protected $guarded = ['id'];

    /**
     * Mendefinisikan relasi: Setiap 1 Barang memiliki 1 Kategori (Belongs To)
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
