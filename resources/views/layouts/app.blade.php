<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ElectroStock') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-800 bg-slate-50 flex h-screen overflow-hidden">

        @include('layouts.navigation')

        <main class="flex-1 flex flex-col h-screen overflow-hidden">

            @isset($header)
                <header class="bg-white border-b border-gray-200 flex-shrink-0">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <div class="flex-1 overflow-y-auto">
                {{ $slot }}
            </div>

        </main>
    </body>
</html>
