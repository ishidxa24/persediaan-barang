<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Edit Data Barang
            </h2>
            <a href="{{ route('barang.index') }}" class="text-gray-500 hover:text-gray-700 font-semibold text-sm">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                <div class="p-8">

                    <form method="POST" action="{{ route('barang.update', $barang->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-5">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kode Barang (SKU)</label>
                            <input type="text" name="sku" value="{{ $barang->sku ?? $barang->kode_barang }}" required class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="mb-5">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Barang</label>
                            <input type="text" name="nama_barang" value="{{ $barang->nama_barang ?? $barang->nama }}" required class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="mb-5">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                            <select name="kategori_id" required class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}" {{ $barang->kategori_id == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori ?? $kat->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-8">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp)</label>
                            <input type="number" name="harga" value="{{ $barang->harga }}" required class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-lg transition-colors">
                                Update Data Barang
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
