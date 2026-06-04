<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // 1. Menampilkan halaman daftar barang
    public function index()
    {
        $barang = Barang::all();
        $kategori = Kategori::all();

        return view('barang.index', compact('barang', 'kategori'));
    }

    // 2. Form tambah (kosong karena kita pakai pop-up modal di index)
    public function create()
    {
        // Kita butuh data kategori untuk ditampilkan di dropdown form
        $kategori = \App\Models\Kategori::all();

        return view('barang.create', compact('kategori'));
    }

    // 3. Menyimpan data barang baru
    public function store(Request $request)
    {
        Barang::create($request->all());

        return redirect()->back()->with('success', 'Data barang berhasil ditambahkan!');
    }

    // 4. Menampilkan detail satu barang (bisa dibiarkan kosong dulu)
    public function show(string $id)
    {
        //
    }

    // 5. Menampilkan halaman form edit (Ini yang tadi error/tidak terbaca)
    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id); // Cari data barang berdasarkan ID
        $kategori = Kategori::all();       // Ambil data kategori untuk pilihan dropdown

        return view('barang.edit', compact('barang', 'kategori'));
    }

    // 6. Menyimpan perubahan data dari form edit ke database
    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $barang->update($request->all());

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    // 7. Menghapus data dari database
    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus!');
    }
}
