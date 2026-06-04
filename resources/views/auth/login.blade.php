<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - ElectroStock</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md p-6">

        <!-- Bagian Logo & Judul Aplikasi -->
        <div class="flex flex-col items-center mb-8">
            <div class="bg-[#111827] text-white p-3.5 rounded-2xl mb-4 shadow-md">
                <!-- Ikon Box -->
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-extrabold text-[#111827] tracking-tight">ElectroStock</h1>
            <p class="text-gray-400 text-sm font-semibold mt-1">Inventory Management</p>
        </div>

        <!-- Kartu Form Login -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h2 class="text-2xl font-bold text-[#111827] mb-2">Masuk</h2>
            <p class="text-gray-500 text-sm mb-6">Silakan masukkan akun Anda untuk mengakses dashboard.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Input Username (Sistem tetap membaca 'email' sesuai standar bawaan Breeze) -->
                <div class="mb-5">
                    <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">
                        Username
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <!-- Ikon User -->
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <!-- Catatan: name tetap "email" agar tidak perlu mengubah struktur database -->
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="block w-full pl-11 pr-3 py-3 border border-gray-200 rounded-lg text-gray-800 placeholder-gray-400 focus:ring-[#111827] focus:border-[#111827] sm:text-sm transition-colors"
                            placeholder="admin_electro (ketik emailmu di sini)">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Input Password -->
                <div class="mb-8" x-data="{ show: false }">
                    <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <!-- Ikon Lock -->
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input id="password" :type="show ? 'text' : 'password'" name="password" required
                            class="block w-full pl-11 pr-11 py-3 border border-gray-200 rounded-lg text-gray-800 placeholder-gray-400 focus:ring-[#111827] focus:border-[#111827] sm:text-sm transition-colors"
                            placeholder="••••••••">
                        <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center cursor-pointer text-gray-400 hover:text-gray-600 transition-colors" @click="show = !show">
                            <!-- Ikon Eye (Mata) -->
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="w-full flex items-center justify-center px-4 py-3 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-[#111827] hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-all">
                    Masuk ke Dashboard
                    <!-- Ikon Panah -->
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </form>

        </div>
    </div>
</body>
</html>
