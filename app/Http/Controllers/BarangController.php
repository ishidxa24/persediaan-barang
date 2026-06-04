<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Tambahan untuk bikin SKU otomatis

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::with('kategori')->latest()->get();
        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('barang.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        // Validasi form baru kita (tanpa sku dan harga)
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_id' => 'required',
            'stok'        => 'required|integer|min:0',
        ]);

        // GENERATE SKU OTOMATIS: Gabungan 'BRG-' dan 6 huruf/angka acak
        $skuOtomatis = 'BRG-' . strtoupper(Str::random(6));

        // Simpan ke database
        Barang::create([
            'sku'          => $skuOtomatis,
            'nama_barang'  => $request->nama_barang,
            'kategori_id'  => $request->kategori_id,
            'stok'         => $request->stok,
            'stok_minimum' => 5, // Default peringatan stok merah di angka 5
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategori = Kategori::all();
        return view('barang.edit', compact('barang', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        // Validasi form edit kita (hanya nama dan kategori)
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_id' => 'required',
        ]);

        $barang = Barang::findOrFail($id);

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus!');
    }
}
