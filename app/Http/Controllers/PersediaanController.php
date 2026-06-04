<?php

namespace App\Http\Controllers;

use App\Models\Persediaan;
use App\Models\Barang;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PersediaanController extends Controller
{
    // 1. Menampilkan halaman persediaan + statistik + filter tab
    public function index(Request $request)
    {
        $filter = $request->query('filter'); // null | 'masuk' | 'keluar'

        $query = Persediaan::with('barang')->latest();

        if (in_array($filter, ['masuk', 'keluar'])) {
            $query->where('tipe', $filter);
        }

        // Pakai paginate agar tombol pagination benar-benar berfungsi
        $persediaan = $query->paginate(10)->withQueryString();

        // Master barang untuk dropdown di modal
        $barang = Barang::all();

        // Statistik untuk kartu di atas (otomatis dari data, bukan angka statis)
        $barangMasuk      = (int) Persediaan::where('tipe', 'masuk')->sum('jumlah');
        $barangKeluar     = (int) Persediaan::where('tipe', 'keluar')->sum('jumlah');
        $stokTersedia     = $barangMasuk - $barangKeluar;
        $aktivitasHariIni = Persediaan::whereDate('created_at', today())->count();

        return view('persediaan.index', compact(
            'persediaan',
            'barang',
            'filter',
            'barangMasuk',
            'barangKeluar',
            'stokTersedia',
            'aktivitasHariIni'
        ));
    }

    // 2. Simpan transaksi + hitung stok akhir otomatis
    public function store(Request $request)
    {
        $request->validate([
            'tipe'       => 'required|in:masuk,keluar',
            // Memakai nama CLASS model, bukan nama tabel.
            // Jadi tidak masalah tabelnya bernama "barang" atau "barangs".
            'barang_id'  => 'required|exists:' . Barang::class . ',id',
            'jumlah'     => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        // Cari transaksi terakhir barang ini untuk tahu stok sebelumnya
        $transaksiTerakhir = Persediaan::where('barang_id', $request->barang_id)
            ->latest()
            ->first();

        $stokSebelumnya = $transaksiTerakhir ? $transaksiTerakhir->stok_akhir : 0;

        $stokAkhir = $request->tipe === 'masuk'
            ? $stokSebelumnya + $request->jumlah
            : $stokSebelumnya - $request->jumlah;

        Persediaan::create([
            'tipe'       => $request->tipe,
            'barang_id'  => $request->barang_id,
            'jumlah'     => $request->jumlah,
            'stok_akhir' => $stokAkhir,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('persediaan.index')
            ->with('success', 'Transaksi persediaan berhasil dicatat!');
    }

    // 3. Export ke CSV (bisa dibuka di Excel) -- tanpa package tambahan
    public function export(): StreamedResponse
    {
        $persediaan = Persediaan::with('barang')->latest()->get();

        $fileName = 'persediaan_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function () use ($persediaan) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 supaya karakter Indonesia tidak rusak di Excel
            fwrite($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['Tanggal', 'Tipe', 'SKU', 'Nama Barang', 'Jumlah', 'Stok Akhir', 'Keterangan']);

            foreach ($persediaan as $item) {
                fputcsv($handle, [
                    optional($item->created_at)->format('d-m-Y H:i'),
                    $item->tipe,
                    optional($item->barang)->sku ?? optional($item->barang)->kode_barang,
                    optional($item->barang)->nama_barang ?? optional($item->barang)->nama,
                    $item->jumlah,
                    $item->stok_akhir,
                    $item->keterangan,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    // 4. Hapus transaksi (tombol titik-tiga di kolom Aksi)
    public function destroy(string $id)
    {
        Persediaan::findOrFail($id)->delete();

        return redirect()->route('persediaan.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
