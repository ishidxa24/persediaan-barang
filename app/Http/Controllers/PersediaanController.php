<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori; // PASTIKAN INI ADA
use App\Models\Persediaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PersediaanController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter');

        $query = Persediaan::with('barang')->latest();

        if ($filter && in_array($filter, ['masuk', 'keluar'])) {
            $query->where('tipe', $filter);
        }

        $persediaan = $query->paginate(10);

        $barang = Barang::all();

        // INI TAMBAHANNYA: Ambil semua data Kategori
        $kategori = Kategori::all();

        // Data untuk kartu statistik
        $barangMasuk = Persediaan::where('tipe', 'masuk')->sum('jumlah');
        $barangKeluar = Persediaan::where('tipe', 'keluar')->sum('jumlah');
        $stokTersedia = Barang::count();
        $aktivitasHariIni = Persediaan::whereDate('created_at', today())->count();

        // PASTIKAN $kategori DIKIRIM KE VIEW
        return view('persediaan.index', compact('persediaan', 'barang', 'kategori', 'filter', 'barangMasuk', 'barangKeluar', 'stokTersedia', 'aktivitasHariIni'));
    }

    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'barang_id'  => 'required|exists:barangs,id',
            'tipe'       => 'required|in:masuk,keluar',
            'jumlah'     => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $barang = Barang::findOrFail($request->barang_id);

            // Validasi Stok Keluar
            if ($request->tipe === 'keluar' && $barang->stok < $request->jumlah) {
                return back()->with('error', 'Stok tidak mencukupi!');
            }

            // Hitung Stok Akhir
            $stokBaru = ($request->tipe === 'masuk')
                        ? $barang->stok + $request->jumlah
                        : $barang->stok - $request->jumlah;

            // Simpan Riwayat
            Persediaan::create([
                'barang_id'  => $request->barang_id,
                'tipe'       => $request->tipe,
                'jumlah'     => $request->jumlah,
                'stok_akhir' => $stokBaru,
                'keterangan' => $request->keterangan,
            ]);

            // UPDATE STOK BARANG
            DB::table('barangs')->where('id', $barang->id)->update(['stok' => $stokBaru]);

            DB::commit();
            return redirect()->route('persediaan.index')->with('success', 'Transaksi berhasil & stok diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $persediaan = Persediaan::findOrFail($id);
            $barang = Barang::findOrFail($persediaan->barang_id);

            // Kembalikan Stok
            $stokBaru = ($persediaan->tipe === 'masuk')
                        ? $barang->stok - $persediaan->jumlah
                        : $barang->stok + $persediaan->jumlah;

            DB::table('barangs')->where('id', $barang->id)->update(['stok' => $stokBaru]);

            $persediaan->delete();

            DB::commit();
            return redirect()->route('persediaan.index')->with('success', 'Riwayat dihapus & stok dikembalikan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus riwayat!');
        }
    }

    public function export()
    {
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=Laporan_Persediaan_" . date('Y-m-d') . ".csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Tanggal', 'Kode Barang', 'Nama Barang', 'Tipe Transaksi', 'Jumlah', 'Stok Akhir', 'Keterangan'];

        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $persediaans = Persediaan::with('barang')->get();

            foreach ($persediaans as $item) {
                fputcsv($file, [
                    $item->created_at->format('d-m-Y H:i'),
                    $item->barang->sku ?? '-',
                    $item->barang->nama_barang ?? '-',
                    ucfirst($item->tipe),
                    $item->jumlah,
                    $item->stok_akhir,
                    $item->keterangan
                ]);
            }
            fclose($file);
        };

        return new \Symfony\Component\HttpFoundation\StreamedResponse($callback, 200, $headers);
    }
}
