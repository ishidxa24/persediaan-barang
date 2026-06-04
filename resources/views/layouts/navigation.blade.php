<aside class="w-64 bg-white border-r border-gray-200 flex flex-col h-full flex-shrink-0">
    <div class="p-6 pb-2">
        <h1 class="text-2xl font-extrabold text-[#111827] tracking-tight">ElectroStock</h1>
        <p class="text-xs text-gray-400 font-bold mt-1">Inventory Management</p>
    </div>

    <div class="flex-1 overflow-y-auto px-4 py-4 space-y-1">

        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2.5 mb-2 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700 font-bold border-r-4 border-blue-600' : 'text-gray-500 hover:bg-gray-50 font-medium' }} rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            Dashboard
        </a>

        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-6 px-4">Master Data</p>

        <a href="{{ route('kategori.index') }}" class="flex items-center px-4 py-2.5 {{ request()->routeIs('kategori.*') ? 'bg-blue-50 text-blue-700 font-bold border-r-4 border-blue-600' : 'text-gray-500 hover:bg-gray-50 font-medium' }} rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            Kategori Barang
        </a>

        <a href="{{ route('barang.index') }}" class="flex items-center px-4 py-2.5 {{ request()->routeIs('barang.*') ? 'bg-blue-50 text-blue-700 font-bold border-r-4 border-blue-600' : 'text-gray-500 hover:bg-gray-50 font-medium' }} rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            Daftar Barang
        </a>

        <a href="#" class="flex items-center px-4 py-2.5 text-gray-500 hover:bg-gray-50 font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            Daftar Pengguna
        </a>

        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-6 px-4">Inventory</p>

        <a href="{{ route('persediaan.index') }}" class="flex items-center px-4 py-2.5 {{ request()->routeIs('persediaan.*') ? 'bg-blue-50 text-blue-700 font-bold border-r-4 border-blue-600' : 'text-gray-500 hover:bg-gray-50 font-medium' }} rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            Persediaan Barang
        </a>

        <a href="#" class="flex items-center px-4 py-2.5 text-gray-500 hover:bg-gray-50 font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Laporan
        </a>
    </div>

    <div class="p-4 border-t border-gray-200">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center px-4 py-2 text-gray-500 hover:text-red-600 hover:bg-red-50 font-bold rounded-lg transition-colors">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Log Out
            </button>
        </form>
    </div>
</aside>
