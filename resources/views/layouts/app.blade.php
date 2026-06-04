<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ElectroStock') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts (Vite) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">

        <div class="min-h-screen flex">

            <!-- 1. Memanggil komponen Sidebar yang baru dibuat -->
            @include('layouts.sidebar')

            <!-- 2. Area Konten Utama (Diberi margin kiri 64 agar tidak tertutup sidebar) -->
            <div class="flex-1 md:ml-64 flex flex-col min-h-screen transition-all duration-300">

                <!-- Header Halaman -->
                @if (isset($header))
                    <header class="bg-white border-b border-gray-200">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8 h-[72px] flex items-center">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <!-- Isi Konten -->
                <main class="flex-1">
                    {{ $slot }}
                </main>

            </div>
        </div>

    </body>
</html>
