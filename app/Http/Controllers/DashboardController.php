<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Persediaan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKategori = Kategori::count();
        $totalBarang = Barang::count();
        $totalBarangMasuk = Persediaan::where('tipe', 'masuk')->sum('jumlah');
        $totalBarangKeluar = Persediaan::where('tipe', 'keluar')->sum('jumlah');

        // Ambil 5 riwayat transaksi terbaru
        $riwayatTerbaru = Persediaan::with('barang')->latest()->take(5)->get();

        // TAMBAHAN BARU: Ambil barang dengan stok tertinggi dan terendah
        // (Pastikan ada data barang, jika tidak ada, kembalikan null agar tidak error)
        $stokTertinggi = Barang::orderBy('stok', 'desc')->first();
        $stokTerendah = Barang::orderBy('stok', 'asc')->first();

        return view('dashboard', compact(
            'totalKategori',
            'totalBarang',
            'totalBarangMasuk',
            'totalBarangKeluar',
            'riwayatTerbaru',
            'stokTertinggi',
            'stokTerendah'
        ));
    }
}
