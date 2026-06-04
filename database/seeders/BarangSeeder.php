<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        // Buat beberapa kategori
        $elektronik = Kategori::create(['nama_kategori' => 'Elektronik']);
        $gadget     = Kategori::create(['nama_kategori' => 'Gadget']);
        $aksesoris  = Kategori::create(['nama_kategori' => 'Aksesoris']);

        // Buat contoh barang
        $barang = [
            ['kategori_id' => $gadget->id,     'sku' => 'ELC-PS5-001',  'nama_barang' => 'Sony PlayStation 5 Console',  'stok' => 150, 'stok_minimum' => 10],
            ['kategori_id' => $gadget->id,     'sku' => 'APP-IP15-P02', 'nama_barang' => 'iPhone 15 Pro Max 256GB',     'stok' => 28,  'stok_minimum' => 5],
            ['kategori_id' => $gadget->id,     'sku' => 'MS-XBS-X1',    'nama_barang' => 'Xbox Series X Carbon Black',   'stok' => 40,  'stok_minimum' => 8],
            ['kategori_id' => $aksesoris->id,  'sku' => 'LOG-MX3S',     'nama_barang' => 'Logitech MX Master 3S',        'stok' => 2,   'stok_minimum' => 10],
            ['kategori_id' => $elektronik->id, 'sku' => 'DEL-U27-4K',   'nama_barang' => 'Dell UltraSharp 27" 4K',       'stok' => 1,   'stok_minimum' => 5],
        ];

        foreach ($barang as $item) {
            Barang::create($item);
        }
    }
}
