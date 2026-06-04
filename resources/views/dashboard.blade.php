<x-app-layout>
    <x-slot name="header">
        <div class="w-full flex flex-col justify-start">
            <h2 class="font-bold text-3xl text-gray-900 leading-tight">
                Dashboard Overview
            </h2>
            <p class="text-sm text-gray-500 mt-2 font-medium">Ringkasan data master dan aktivitas inventaris sistem Anda.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center gap-4 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total Kategori</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalKategori }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center gap-4 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total Barang (SKU)</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalBarang }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center gap-4 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-full bg-green-50 flex items-center justify-center text-green-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total Unit Masuk</p>
                        <p class="text-2xl font-bold text-green-600">{{ $totalBarangMasuk }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center gap-4 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-red-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total Unit Keluar</p>
                        <p class="text-2xl font-bold text-red-600">{{ $totalBarangKeluar }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="font-bold text-lg text-gray-800">Stok Terbanyak</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Barang dengan ketersediaan paling tinggi</p>
                        </div>
                        <div class="p-2 bg-blue-50 rounded-lg text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11l7-7 7 7M5 19l7-7 7 7"></path></svg>
                        </div>
                    </div>
                    @if($stokTertinggi)
                        <div class="flex items-end gap-3 mt-4">
                            <p class="text-3xl font-extrabold text-blue-600">{{ $stokTertinggi->stok }} <span class="text-base font-semibold text-gray-500">Unit</span></p>
                        </div>
                        <p class="font-bold text-gray-800 mt-2 truncate">{{ $stokTertinggi->nama_barang }}</p>
                        <p class="text-xs text-gray-500 mt-1">Kategori: {{ optional($stokTertinggi->kategori)->nama_kategori ?? 'Tidak ada' }}</p>
                    @else
                        <p class="text-sm text-gray-500 mt-4 italic">Belum ada data barang.</p>
                    @endif
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="font-bold text-lg text-gray-800">Stok Menipis</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Barang yang perlu segera di-restock</p>
                        </div>
                        <div class="p-2 bg-red-50 rounded-lg text-red-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13l-7 7-7-7m14-8l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    @if($stokTerendah)
                        <div class="flex items-end gap-3 mt-4">
                            <p class="text-3xl font-extrabold {{ $stokTerendah->stok <= 5 ? 'text-red-600' : 'text-orange-500' }}">{{ $stokTerendah->stok }} <span class="text-base font-semibold text-gray-500">Unit</span></p>
                        </div>
                        <p class="font-bold text-gray-800 mt-2 truncate">{{ $stokTerendah->nama_barang }}</p>
                        <p class="text-xs text-gray-500 mt-1">Kategori: {{ optional($stokTerendah->kategori)->nama_kategori ?? 'Tidak ada' }}</p>
                    @else
                        <p class="text-sm text-gray-500 mt-4 italic">Belum ada data barang.</p>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200 mt-6">
                <div class="p-5 border-b border-gray-200 flex justify-between items-center bg-white">
                    <h3 class="font-bold text-lg text-gray-800">5 Transaksi Persediaan Terakhir</h3>
                    <a href="{{ route('persediaan.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Lihat Semua &rarr;</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-[11px] text-gray-500 uppercase tracking-wider border-b border-gray-200">
                                <th class="px-5 py-4 font-bold">Waktu</th>
                                <th class="px-5 py-4 font-bold">Nama Barang</th>
                                <th class="px-5 py-4 font-bold text-center">Tipe</th>
                                <th class="px-5 py-4 font-bold text-center">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            @forelse($riwayatTerbaru as $item)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-5 py-4">
                                    <p class="font-bold text-gray-800">{{ $item->created_at->diffForHumans() }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->created_at->format('d M Y - H:i') }}</p>
                                </td>
                                <td class="px-5 py-4 text-gray-800 font-semibold">
                                    {{ $item->barang->nama_barang ?? $item->barang->nama ?? 'Barang Dihapus' }}
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <span class="px-3 py-1 {{ $item->tipe === 'masuk' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} text-xs font-bold rounded-full">
                                        {{ $item->tipe === 'masuk' ? 'Masuk' : 'Keluar' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center font-extrabold {{ $item->tipe === 'masuk' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $item->tipe === 'masuk' ? '+' : '-' }}{{ $item->jumlah }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada aktivitas persediaan.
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
