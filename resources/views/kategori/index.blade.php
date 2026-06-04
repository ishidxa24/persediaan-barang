<x-app-layout>

    <x-slot name="header">
        <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Kategori Barang</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola pengelompokan barang berdasarkan kategori.</p>
            </div>
            <button type="button" onclick="openKategoriModal('create')"
                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2.5 px-4 rounded-lg shadow-sm transition-colors flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                Tambah Kategori
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div id="successAlert" class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg" role="alert">
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-[11px] text-gray-500 uppercase tracking-wider border-b border-gray-200">
                                <th class="px-5 py-4 font-bold text-center">No</th>
                                <th class="px-5 py-4 font-bold">Nama Kategori</th>
                                <th class="px-5 py-4 font-bold">Deskripsi</th>
                                <th class="px-5 py-4 font-bold text-center">Jumlah Barang</th>
                                <th class="px-5 py-4 font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            @forelse($kategori as $index => $k)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-5 py-4 text-center text-gray-500 font-medium">{{ $index + 1 }}</td>
                                    <td class="px-5 py-4 font-bold text-gray-800">{{ $k->nama_kategori ?? $k->nama }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $k->deskripsi ?: '-' }}</td>
                                    <td class="px-5 py-4 text-center">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">{{ $k->barang_count ?? 0 }} barang</span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <button type="button"
                                                    class="edit-kategori-btn text-blue-600 hover:text-blue-800 text-xs font-bold"
                                                    data-id="{{ $k->id }}"
                                                    data-nama="{{ e($k->nama_kategori ?? $k->nama) }}"
                                                    data-deskripsi="{{ e($k->deskripsi) }}">Edit</button>
                                            <span class="text-gray-300">|</span>
                                            <form method="POST" action="{{ route('kategori.destroy', $k->id) }}"
                                                  onsubmit="return confirm('Hapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-bold">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center text-gray-400">
                                        Belum ada kategori. Klik <span class="font-semibold text-gray-600">"Tambah Kategori"</span> untuk membuat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH / EDIT (vanilla JS, default tersembunyi dengan class "hidden") --}}
    <div id="kategoriModal" class="hidden fixed inset-0 z-50 items-center justify-center p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm" onclick="closeKategoriModal()"></div>

        <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-lg border border-gray-100">
            <form id="kategoriForm" method="POST" action="">
                @csrf
                <span id="kategoriMethod"></span>

                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 id="kategoriModalTitle" class="text-xl font-bold text-gray-900 mb-5">Tambah Kategori</h3>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kategori</label>
                        <input type="text" id="input_nama_kategori" name="nama_kategori" required
                               placeholder="Contoh: Elektronik"
                               class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi (opsional)</label>
                        <textarea id="input_deskripsi" name="deskripsi" rows="2"
                                  placeholder="Keterangan singkat kategori..."
                                  class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                </div>

                <div class="bg-gray-50 px-4 py-4 sm:px-6 flex justify-end gap-3 border-t border-gray-100">
                    <button type="button" onclick="closeKategoriModal()"
                            class="inline-flex justify-center rounded-lg border border-gray-300 px-4 py-2.5 bg-white text-sm font-bold text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
                    <button type="submit"
                            class="inline-flex justify-center rounded-lg border border-transparent px-5 py-2.5 bg-blue-600 text-sm font-bold text-white hover:bg-blue-700 shadow-sm transition-colors">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const kModal   = document.getElementById('kategoriModal');
        const kForm    = document.getElementById('kategoriForm');
        const kTitle   = document.getElementById('kategoriModalTitle');
        const kNama    = document.getElementById('input_nama_kategori');
        const kDesk    = document.getElementById('input_deskripsi');
        const kMethod  = document.getElementById('kategoriMethod');
        const kStoreUrl = "{{ route('kategori.store') }}";
        const kBaseUrl  = "{{ url('kategori') }}";

        function openKategoriModal(mode, data) {
            if (mode === 'create') {
                kTitle.textContent = 'Tambah Kategori';
                kForm.action = kStoreUrl;
                kMethod.innerHTML = '';
                kNama.value = '';
                kDesk.value = '';
            } else {
                kTitle.textContent = 'Edit Kategori';
                kForm.action = kBaseUrl + '/' + data.id;
                kMethod.innerHTML = '<input type="hidden" name="_method" value="PUT">';
                kNama.value = data.nama_kategori || '';
                kDesk.value = data.deskripsi || '';
            }
            kModal.classList.remove('hidden');
            kModal.classList.add('flex');
        }

        function closeKategoriModal() {
            kModal.classList.add('hidden');
            kModal.classList.remove('flex');
        }

        // Tombol Edit di tabel
        document.querySelectorAll('.edit-kategori-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                openKategoriModal('edit', {
                    id: btn.dataset.id,
                    nama_kategori: btn.dataset.nama,
                    deskripsi: btn.dataset.deskripsi
                });
            });
        });

        // Auto-hide notifikasi sukses
        const kAlert = document.getElementById('successAlert');
        if (kAlert) setTimeout(function () { kAlert.style.display = 'none'; }, 4000);
    </script>
</x-app-layout>
