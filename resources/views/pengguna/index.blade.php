<x-app-layout>
    <x-slot name="header">
        <!-- Tambahan w-full di baris bawah ini -->
        <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Daftar Pengguna</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola hak akses dan data akun pengguna sistem.</p>
            </div>
            <button type="button" onclick="openPenggunaModal()" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2.5 px-4 rounded-lg shadow-sm transition-colors flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                Tambah Pengguna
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
            @if(session('error'))
                <div id="errorAlert" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg" role="alert">
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-[11px] text-gray-500 uppercase tracking-wider border-b border-gray-200">
                                <th class="px-6 py-4 font-bold">Nama Pengguna</th>
                                <th class="px-6 py-4 font-bold">Email</th>
                                <th class="px-6 py-4 font-bold text-center">Tanggal Dibuat</th>
                                <th class="px-6 py-4 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            @forelse($pengguna as $user)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center uppercase">
                                                {{ substr($user->name, 0, 2) }}
                                            </div>
                                            <p class="font-bold text-gray-800">{{ $user->name }}</p>
                                            @if(auth()->id() == $user->id)
                                                <span class="px-2 py-0.5 bg-green-100 text-green-700 text-[10px] font-bold rounded-full">Anda</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 font-medium">{{ $user->email }}</td>
                                    <td class="px-6 py-4 text-center text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-right">
                                        @if(auth()->id() != $user->id)
                                        <form method="POST" action="{{ route('pengguna.destroy', $user->id) }}" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 font-semibold text-sm">Hapus</button>
                                        </form>
                                        @else
                                        <span class="text-gray-300 text-sm">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada data pengguna.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH PENGGUNA --}}
    <div id="penggunaModal" class="hidden fixed inset-0 z-50 items-center justify-center p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm" onclick="closePenggunaModal()"></div>
        <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-md border border-gray-100">
            <form method="POST" action="{{ route('pengguna.store') }}">
                @csrf
                <div class="bg-white px-6 pt-6 pb-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-5">Tambah Pengguna Baru</h3>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                        <input type="text" name="name" required placeholder="Contoh: Budi Santoso" class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Alamat Email</label>
                        <input type="email" name="email" required placeholder="Contoh: budi@email.com" class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Password (Minimal 8 Karakter)</label>
                        <input type="password" name="password" required placeholder="Masukkan password rahasia..." class="shadow-sm border-gray-300 rounded-lg w-full focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 rounded-b-xl border-t border-gray-100">
                    <button type="button" onclick="closePenggunaModal()" class="inline-flex justify-center rounded-lg border border-gray-300 px-4 py-2 bg-white text-sm font-bold text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
                    <button type="submit" class="inline-flex justify-center rounded-lg border border-transparent px-4 py-2 bg-blue-600 text-sm font-bold text-white hover:bg-blue-700 transition-colors">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const pengModal = document.getElementById('penggunaModal');
        function openPenggunaModal() {
            pengModal.classList.remove('hidden');
            pengModal.classList.add('flex');
        }
        function closePenggunaModal() {
            pengModal.classList.add('hidden');
            pengModal.classList.remove('flex');
        }
        const sAlert = document.getElementById('successAlert');
        const eAlert = document.getElementById('errorAlert');
        if (sAlert) setTimeout(() => sAlert.style.display = 'none', 4000);
        if (eAlert) setTimeout(() => eAlert.style.display = 'none', 5000);
    </script>
</x-app-layout>
