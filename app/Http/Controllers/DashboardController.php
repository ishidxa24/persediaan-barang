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
        // Mengambil total angka untuk kartu statistik
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();

        // Menghitung total jumlah barang yang masuk dan keluar sejauh ini
        $totalBarangMasuk = Persediaan::where('tipe', 'masuk')->sum('jumlah');
        $totalBarangKeluar = Persediaan::where('tipe', 'keluar')->sum('jumlah');

        // Mengambil 5 aktivitas/transaksi paling baru untuk tabel riwayat singkat
        $riwayatTerbaru = Persediaan::with('barang')->latest()->take(5)->get();

        // Mengirim semua variabel data ke tampilan dashboard
        return view('dashboard', compact(
            'totalBarang',
            'totalKategori',
            'totalBarangMasuk',
            'totalBarangKeluar',
            'riwayatTerbaru'
        ));
    }
}
