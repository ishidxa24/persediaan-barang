<x-app-layout>
    <div x-data="{ isDeleteModalOpen: false, deleteUrl: '' }">

        <x-slot name="header">
            <div class="w-full flex justify-between items-center">
                <div>
                    <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                        Daftar Barang
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Kelola data master barang inventaris Anda.</p>
                </div>
                <a href="{{ route('barang.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2.5 px-4 rounded-lg shadow-sm transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Barang
                </a>
            </div>
        </x-slot>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
                        <span class="block sm:inline font-semibold">{{ session('success') }}</span>
                    </div>
                @endif

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                    <div class="p-6 border-b border-gray-200 bg-white">
                        <h3 class="font-bold text-lg text-gray-800">Semua Barang</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider border-b border-gray-200">
                                    <th class="px-6 py-4 font-bold text-left">Nama Barang</th>
                                    <th class="px-6 py-4 font-bold text-center">Kategori</th>
                                    <th class="px-6 py-4 font-bold text-center">Stok</th>
                                    <th class="px-6 py-4 font-bold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-100">
                                @forelse($barang as $item)
                                <tr class="hover:bg-gray-50 transition-colors">

                                    <td class="px-6 py-4 font-bold text-gray-800 text-left">
                                        {{ $item->nama_barang ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 text-center">
                                        {{ $item->kategori->nama_kategori ?? $item->kategori->nama ?? $item->kategori_id ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        @if($item->stok <= $item->stok_minimum)
                                            <span class="inline-flex items-center justify-center px-3 py-1 bg-red-100 text-red-700 text-xs font-extrabold rounded-full border border-red-200">
                                                {{ $item->stok }} Unit
                                            </span>
                                        @else
                                            <span class="inline-flex items-center justify-center px-3 py-1 bg-green-50 text-green-700 text-xs font-extrabold rounded-full border border-green-200">
                                                {{ $item->stok }} Unit
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-right font-semibold">
                                        <div class="flex justify-end gap-4 items-center">
                                            <a href="{{ route('barang.edit', $item->id) }}" class="text-blue-600 hover:text-blue-800">Edit</a>

                                            <button type="button"
                                                    @click="isDeleteModalOpen = true; deleteUrl = '{{ route('barang.destroy', $item->id) }}'"
                                                    class="text-red-500 hover:text-red-700 font-semibold">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        Belum ada data barang. Silakan tambah barang baru.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="isDeleteModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">

                <div x-show="isDeleteModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity" @click="isDeleteModalOpen = false" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="isDeleteModalOpen"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-sm sm:w-full border border-gray-100">

                    <div class="bg-white px-4 pt-6 pb-6 sm:p-8">
                        <div class="flex flex-col items-center justify-center text-center">
                            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-50 mb-5">
                                <svg class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-extrabold text-gray-900 mb-2" id="modal-title">Hapus Data Barang?</h3>
                            <p class="text-sm text-gray-500">
                                Apakah Anda yakin ingin menghapus barang ini?<br>Data yang sudah dihapus <span class="font-bold text-gray-700">tidak dapat dikembalikan</span>.
                            </p>
                        </div>
                    </div>

                    <form method="POST" :action="deleteUrl" class="px-6 py-4 bg-gray-50 flex justify-center gap-3 border-t border-gray-100">
                        @csrf
                        @method('DELETE')
                        <button type="button" @click="isDeleteModalOpen = false" class="w-1/2 inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 bg-white text-sm font-bold text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="w-1/2 inline-flex justify-center rounded-xl border border-transparent px-4 py-2.5 bg-red-600 text-sm font-bold text-white hover:bg-red-700 shadow-sm transition-colors">
                            Ya, Hapus!
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>
</x-app-layout>
