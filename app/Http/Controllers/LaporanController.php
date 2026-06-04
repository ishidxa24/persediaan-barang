<?php

namespace App\Http\Controllers;

use App\Models\Persediaan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Menangkap request filter dari form (default: bulan & tahun saat ini)
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        $tipe = $request->input('tipe', 'semua');

        // 2. Mulai menyusun query dari model Persediaan
        $query = Persediaan::with('barang');

        // 3. Terapkan filter ke dalam query database
        if ($bulan !== 'semua') {
            $query->whereMonth('created_at', $bulan);
        }

        if ($tahun !== 'semua') {
            $query->whereYear('created_at', $tahun);
        }

        if ($tipe !== 'semua') {
            $query->where('tipe', $tipe);
        }

        // 4. Eksekusi query (ambil data terbaru)
        $laporan = $query->latest()->get();

        // 5. Hitung angka untuk kartu ringkasan di atas tabel
        $totalTransaksi = $laporan->count();
        $totalMasuk = $laporan->where('tipe', 'masuk')->sum('jumlah');
        $totalKeluar = $laporan->where('tipe', 'keluar')->sum('jumlah');

        // 6. Kirim semua data ke tampilan
        return view('laporan.index', compact(
            'laporan',
            'bulan',
            'tahun',
            'tipe',
            'totalTransaksi',
            'totalMasuk',
            'totalKeluar'
        ));
    }
}
