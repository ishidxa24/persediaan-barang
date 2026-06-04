<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    // Mengizinkan semua kolom diisi, kecuali kolom 'id'
    protected $guarded = ['id'];
}
