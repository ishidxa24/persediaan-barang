<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Laporan Inventaris</h2>
                <p class="text-sm text-gray-500 mt-1">Lihat, filter, dan unduh laporan pergerakan barang secara rinci.</p>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="window.print()" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-bold py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Print Laporan
                </button>
                <button type="button" class="bg-red-600 hover:bg-red-700 text-white text-sm font-bold py-2.5 px-5 rounded-lg shadow-sm transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Export PDF
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-col md:flex-row items-end gap-4">

                    <div class="w-full md:w-1/4">
                        <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Bulan</label>
                        <select name="bulan" class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500 text-sm font-medium">
                            <option value="semua" {{ $bulan == 'semua' ? 'selected' : '' }}>Semua Bulan</option>
                            <option value="01" {{ $bulan == '01' ? 'selected' : '' }}>Januari</option>
                            <option value="02" {{ $bulan == '02' ? 'selected' : '' }}>Februari</option>
                            <option value="03" {{ $bulan == '03' ? 'selected' : '' }}>Maret</option>
                            <option value="04" {{ $bulan == '04' ? 'selected' : '' }}>April</option>
                            <option value="05" {{ $bulan == '05' ? 'selected' : '' }}>Mei</option>
                            <option value="06" {{ $bulan == '06' ? 'selected' : '' }}>Juni</option>
                            <option value="07" {{ $bulan == '07' ? 'selected' : '' }}>Juli</option>
                            <option value="08" {{ $bulan == '08' ? 'selected' : '' }}>Agustus</option>
                            <option value="09" {{ $bulan == '09' ? 'selected' : '' }}>September</option>
                            <option value="10" {{ $bulan == '10' ? 'selected' : '' }}>Oktober</option>
                            <option value="11" {{ $bulan == '11' ? 'selected' : '' }}>November</option>
                            <option value="12" {{ $bulan == '12' ? 'selected' : '' }}>Desember</option>
                        </select>
                    </div>

                    <div class="w-full md:w-1/4">
                        <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Tahun</label>
                        <select name="tahun" class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500 text-sm font-medium">
                            <option value="semua" {{ $tahun == 'semua' ? 'selected' : '' }}>Semua Tahun</option>
                            @php
                                $currentYear = date('Y');
                            @endphp
                            @for($i = $currentYear; $i >= 2023; $i--)
                                <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="w-full md:w-1/4">
                        <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Jenis Transaksi</label>
                        <select name="tipe" class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500 text-sm font-medium">
                            <option value="semua" {{ $tipe == 'semua' ? 'selected' : '' }}>Semua Jenis</option>
                            <option value="masuk" {{ $tipe == 'masuk' ? 'selected' : '' }}>Hanya Barang Masuk</option>
                            <option value="keluar" {{ $tipe == 'keluar' ? 'selected' : '' }}>Hanya Barang Keluar</option>
                        </select>
                    </div>

                    <div class="w-full md:w-auto">
                        <button type="submit" class="w-full bg-[#0d6efd] hover:bg-blue-700 text-white text-sm font-bold py-2.5 px-6 rounded-lg shadow-sm transition-colors">
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center gap-5">
                    <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total Transaksi</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($totalTransaksi) }} <span class="text-sm font-medium text-gray-500">Trx</span></p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center gap-5">
                    <div class="w-12 h-12 rounded-full bg-green-50 flex items-center justify-center text-green-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total Barang Masuk</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($totalMasuk) }} <span class="text-sm font-medium text-gray-500">Unit</span></p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center gap-5">
                    <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-red-500 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total Barang Keluar</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($totalKeluar) }} <span class="text-sm font-medium text-gray-500">Unit</span></p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
                <div class="p-5 border-b border-gray-200 bg-white">
                    <h3 class="font-bold text-lg text-gray-800">Laporan Pergerakan Barang</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-[11px] text-gray-500 uppercase tracking-wider border-b border-gray-200">
                                <th class="px-5 py-4 font-bold">Tanggal</th>
                                <th class="px-5 py-4 font-bold">SKU / Kode</th>
                                <th class="px-5 py-4 font-bold">Nama Barang</th>
                                <th class="px-5 py-4 font-bold text-center">Jenis</th>
                                <th class="px-5 py-4 font-bold text-center">Jumlah</th>
                                <th class="px-5 py-4 font-bold text-center">Stok Akhir</th>
                                <th class="px-5 py-4 font-bold">Operator</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            @forelse($laporan as $item)
                                @php
                                    $sku = $item->barang->sku ?? $item->barang->kode_barang ?? '-';
                                    $namaBarang = $item->barang->nama_barang ?? $item->barang->nama ?? 'Barang tidak ditemukan';
                                    $operator = $item->keterangan ?: 'System';
                                    $initials = \Illuminate\Support\Str::upper(
                                        collect(explode(' ', $operator))->take(2)->map(fn($w) => mb_substr($w, 0, 1))->implode('')
                                    );
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <p class="font-bold text-gray-800">{{ optional($item->created_at)->translatedFormat('d M Y') }}</p>
                                        <p class="text-xs text-gray-500">{{ optional($item->created_at)->format('H:i') }} WIB</p>
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="font-bold text-blue-600">{{ $sku }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="text-gray-800 font-semibold">{{ $namaBarang }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-center whitespace-nowrap">
                                        @if($item->tipe === 'masuk')
                                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Masuk</span>
                                        @else
                                            <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-center whitespace-nowrap font-extrabold {{ $item->tipe === 'masuk' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $item->tipe === 'masuk' ? '+' : '-' }}{{ $item->jumlah }}
                                    </td>
                                    <td class="px-5 py-4 text-center whitespace-nowrap font-bold text-gray-800">
                                        {{ $item->stok_akhir }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 text-[10px] font-bold flex items-center justify-center flex-shrink-0">{{ $initials }}</div>
                                            <span class="text-gray-700 truncate max-w-[120px]">{{ $operator }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-16 text-center">
                                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                        <p class="text-gray-500 font-medium">Tidak ada data transaksi untuk filter yang dipilih.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
