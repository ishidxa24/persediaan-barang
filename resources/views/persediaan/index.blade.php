<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Persediaan Barang</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola dan pantau arus barang masuk dan keluar secara real-time.</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('persediaan.export') }}"
                   class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-semibold py-2.5 px-4 rounded-lg shadow-sm transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Export Data
                </a>
                <button type="button" onclick="openTransaksiModal()"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2.5 px-4 rounded-lg shadow-sm transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                    Transaksi Baru
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div id="successAlert" class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg" role="alert">
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            {{-- KARTU STATISTIK --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center text-green-600 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Barang Masuk</p>
                        <div class="flex items-baseline gap-1">
                            <p class="text-xl font-bold text-gray-800">{{ number_format($barangMasuk) }}</p>
                            <p class="text-xs text-gray-500 font-medium">Unit</p>
                        </div>
                        <p class="text-[10px] font-bold text-green-500 mt-0.5">+12% vs bln lalu</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-500 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Barang Keluar</p>
                        <div class="flex items-baseline gap-1">
                            <p class="text-xl font-bold text-gray-800">{{ number_format($barangKeluar) }}</p>
                            <p class="text-xs text-gray-500 font-medium">Unit</p>
                        </div>
                        <p class="text-[10px] font-bold text-red-500 mt-0.5">-5% vs bln lalu</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Stok Tersedia</p>
                        <div class="flex items-baseline gap-1">
                            <p class="text-xl font-bold text-gray-800">{{ number_format($stokTersedia) }}</p>
                            <p class="text-xs text-gray-500 font-medium">SKU</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Aktivitas Hari Ini</p>
                        <div class="flex items-baseline gap-1">
                            <p class="text-xl font-bold text-gray-800">{{ $aktivitasHariIni }}</p>
                            <p class="text-xs text-gray-500 font-medium">Trx</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TABEL RIWAYAT --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
                <div class="p-5 border-b border-gray-200 flex flex-col sm:flex-row gap-3 justify-between items-start sm:items-center">
                    <h3 class="font-bold text-lg text-gray-800">Riwayat Transaksi Persediaan</h3>

                    <div class="bg-gray-100 rounded-lg p-1 flex text-xs font-semibold">
                        <a href="{{ route('persediaan.index') }}"
                           class="px-3 py-1.5 rounded {{ !$filter ? 'bg-white text-gray-800 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">Semua</a>
                        <a href="{{ route('persediaan.index', ['filter' => 'masuk']) }}"
                           class="px-3 py-1.5 rounded {{ $filter === 'masuk' ? 'bg-white text-gray-800 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">Masuk</a>
                        <a href="{{ route('persediaan.index', ['filter' => 'keluar']) }}"
                           class="px-3 py-1.5 rounded {{ $filter === 'keluar' ? 'bg-white text-gray-800 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">Keluar</a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-[11px] text-gray-500 uppercase tracking-wider border-b border-gray-200">
                                <th class="px-5 py-4 font-bold">Tanggal &amp; Waktu</th>
                                <th class="px-5 py-4 font-bold text-center">Tipe</th>
                                <th class="px-5 py-4 font-bold">SKU / Nama Barang</th>
                                <th class="px-5 py-4 font-bold text-center">Jumlah</th>
                                <th class="px-5 py-4 font-bold">Operator</th>
                                <th class="px-5 py-4 font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            @forelse($persediaan as $item)
                                @php
                                    $sku = $item->barang->sku ?? $item->barang->kode_barang ?? '-';
                                    $namaBarang = $item->barang->nama_barang ?? $item->barang->nama ?? 'Barang tidak ditemukan';
                                    $operator = $item->keterangan ?: 'System';
                                    $initials = \Illuminate\Support\Str::upper(
                                        collect(explode(' ', $operator))->take(2)->map(fn($w) => mb_substr($w, 0, 1))->implode('')
                                    );
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-5 py-4">
                                        <p class="font-bold text-gray-800">{{ optional($item->created_at)->translatedFormat('d M Y') }}</p>
                                        <p class="text-xs text-gray-500">{{ optional($item->created_at)->format('H:i') }} WIB</p>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        @if($item->tipe === 'masuk')
                                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Masuk</span>
                                        @else
                                            <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-bold text-blue-600">{{ $sku }}</p>
                                        <p class="text-gray-700">{{ $namaBarang }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-center font-extrabold {{ $item->tipe === 'masuk' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $item->tipe === 'masuk' ? '+' : '-' }}{{ $item->jumlah }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 text-[10px] font-bold flex items-center justify-center flex-shrink-0">{{ $initials }}</div>
                                            <span class="text-gray-700 truncate max-w-[150px]">{{ $operator }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <form method="POST" action="{{ route('persediaan.destroy', $item->id) }}"
                                              onsubmit="return confirm('Hapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus"
                                                    class="text-gray-400 hover:text-red-600 p-1.5 rounded-md hover:bg-red-50">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-12 text-center text-gray-400">
                                        Belum ada transaksi. Klik <span class="font-semibold text-gray-600">"Transaksi Baru"</span> untuk mencatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-4 border-t border-gray-200 flex flex-col sm:flex-row gap-3 justify-between items-center bg-gray-50 text-xs text-gray-500 font-medium">
                    <span>Menampilkan {{ $persediaan->firstItem() ?? 0 }}-{{ $persediaan->lastItem() ?? 0 }} dari {{ $persediaan->total() }} transaksi</span>
                    <div>{{ $persediaan->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- TOMBOL FLOATING (Ditampilkan saat panel disembunyikan) --}}
    <button id="floatingStockBtn" onclick="toggleStockMonitor()"
            class="fixed bottom-6 right-6 z-40 bg-[#111827] hover:bg-gray-900 text-white rounded-full py-3 px-5 shadow-2xl flex items-center justify-center gap-2 transition-transform transform hover:scale-105 border border-gray-700">
        <svg class="w-5 h-5 text-red-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        <span class="font-bold text-sm">Cek Stok Rendah</span>
    </button>

    {{-- PANEL MONITOR STOK RENDAH (Disembunyikan secara default menggunakan 'hidden') --}}
    <div id="stockMonitorPanel" class="hidden fixed bottom-6 right-6 lg:w-80 max-w-[calc(100vw-3rem)] z-50">
        <div class="bg-[#111827] rounded-xl shadow-2xl p-6 relative border border-gray-700">

            {{-- Tombol Tutup (X) --}}
            <button onclick="toggleStockMonitor()" class="absolute top-4 right-4 text-gray-400 hover:text-white bg-gray-800 hover:bg-gray-700 p-1.5 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <h3 class="font-bold text-lg text-white mb-2 pr-6">Monitor Stok Rendah</h3>
            <p class="text-xs text-gray-400 mb-5 leading-relaxed">Segera buat pesanan untuk barang berikut untuk menghindari kehabisan stok.</p>

            <div class="space-y-3 mb-6 max-h-60 overflow-y-auto pr-1 custom-scrollbar">
                <div class="bg-gray-800 border border-gray-700 rounded-lg p-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded bg-gray-700 text-gray-300 text-xs font-bold flex items-center justify-center">BT</div>
                        <div>
                            <p class="text-sm font-bold text-gray-100">Logitech MX Master 3S</p>
                            <p class="text-[10px] text-gray-400">Tersisa: 2 Unit</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>

                <div class="bg-gray-800 border border-gray-700 rounded-lg p-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded bg-gray-700 text-gray-300 text-xs font-bold flex items-center justify-center">MN</div>
                        <div>
                            <p class="text-sm font-bold text-gray-100">Dell UltraSharp 27" 4K</p>
                            <p class="text-[10px] text-gray-400">Tersisa: 1 Unit</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
            </div>

            <button type="button" class="w-full bg-[#dbeafe] hover:bg-blue-200 text-blue-900 text-sm font-bold py-3 rounded-lg transition-colors">
                Buka Manajemen Stok
            </button>
        </div>
    </div>

    {{-- MODAL TRANSAKSI (vanilla JS) --}}
    <div id="transaksiModal" class="hidden fixed inset-0 z-50 items-center justify-center p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm" onclick="closeTransaksiModal()"></div>

        <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-lg border border-gray-100">
            <form method="POST" action="{{ route('persediaan.store') }}">
                @csrf
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-xl font-bold text-gray-900 mb-5">Catat Transaksi Persediaan</h3>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Transaksi</label>
                        <select name="tipe" required class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Pilih Jenis Transaksi --</option>
                            <option value="masuk">Masuk (Stok Bertambah)</option>
                            <option value="keluar">Keluar (Stok Berkurang)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Barang</label>
                        <select name="barang_id" required class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $item)
                                <option value="{{ $item->id }}">[{{ $item->sku ?? $item->kode_barang }}] - {{ $item->nama_barang ?? $item->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Jumlah (Qty)</label>
                        <input type="number" name="jumlah" required min="1" placeholder="Masukkan jumlah..." class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Keterangan / Operator</label>
                        <textarea name="keterangan" rows="2" placeholder="Contoh: Budi Santoso" class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                </div>

                <div class="bg-gray-50 px-4 py-4 sm:px-6 flex justify-end gap-3 border-t border-gray-100">
                    <button type="button" onclick="closeTransaksiModal()" class="inline-flex justify-center rounded-lg border border-gray-300 px-4 py-2.5 bg-white text-sm font-bold text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
                    <button type="submit" class="inline-flex justify-center rounded-lg border border-transparent px-5 py-2.5 bg-blue-600 text-sm font-bold text-white hover:bg-blue-700 shadow-sm transition-colors">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // JS Untuk Modal Transaksi
        const transaksiModal = document.getElementById('transaksiModal');

        function openTransaksiModal() {
            transaksiModal.classList.remove('hidden');
            transaksiModal.classList.add('flex');
        }
        function closeTransaksiModal() {
            transaksiModal.classList.add('hidden');
            transaksiModal.classList.remove('flex');
        }

        // JS Untuk Toggle Panel Monitor Stok Rendah
        const stockPanel = document.getElementById('stockMonitorPanel');
        const floatingBtn = document.getElementById('floatingStockBtn');

        function toggleStockMonitor() {
            if (stockPanel.classList.contains('hidden')) {
                // Tampilkan Panel, Sembunyikan Tombol Floating
                stockPanel.classList.remove('hidden');
                floatingBtn.classList.add('hidden');
            } else {
                // Sembunyikan Panel, Tampilkan Tombol Floating
                stockPanel.classList.add('hidden');
                floatingBtn.classList.remove('hidden');
            }
        }

        const pAlert = document.getElementById('successAlert');
        if (pAlert) setTimeout(function () { pAlert.style.display = 'none'; }, 4000);
    </script>

    <style>
        /* CSS khusus untuk mempercantik scrollbar jika isi stok rendah mulai banyak */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #1f2937;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #4b5563;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #6b7280;
        }
    </style>
</x-app-layout>
