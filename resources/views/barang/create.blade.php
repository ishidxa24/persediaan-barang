<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Tambah Data Barang Baru
            </h2>
            <a href="{{ route('barang.index') }}" class="text-gray-500 hover:text-gray-700 font-semibold text-sm">
                &larr; Batal & Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                <div class="p-8">

                    <form method="POST" action="{{ route('barang.store') }}">
                        @csrf

                        <div class="mb-5">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kode Barang (SKU)</label>
                            <input type="text" name="sku" required placeholder="Contoh: LAP-001" class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="mb-5">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Barang</label>
                            <input type="text" name="nama_barang" required placeholder="Contoh: Laptop Asus ROG" class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="mb-5">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                            <select name="kategori_id" required class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori ?? $kat->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-8">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp)</label>
                            <input type="number" name="harga" required placeholder="Contoh: 15000000" class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="flex justify-end gap-3">
                            <a href="{{ route('barang.index') }}" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-bold hover:bg-gray-50 transition-colors">
                                Reset
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-lg transition-colors">
                                Simpan Barang
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
