{{-- MODAL TRANSAKSI DENGAN ALPINE JS UNTUK FILTER BARANG OTOMATIS --}}
<div id="transaksiModal" x-data="{ selectedKategori: '' }" class="hidden fixed inset-0 z-50 items-center justify-center p-4">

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
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kategori (Filter)</label>
                    <select x-model="selectedKategori" class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama_kategori ?? $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Barang</label>
                    <select name="barang_id" required class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $item)
                            <option value="{{ $item->id }}"
                                    x-show="selectedKategori == '' || selectedKategori == '{{ $item->kategori_id }}'">
                                {{ $item->nama_barang ?? $item->nama }}
                            </option>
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
</script>
