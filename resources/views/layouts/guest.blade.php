<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Arpica Ramen</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-zinc-900 antialiased bg-zinc-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <div class="mb-6 text-center">
                <a href="{{ route('home') }}" class="text-lg font-bold tracking-widest uppercase text-zinc-900">
                    Arpica Ramen
                </a>
                <p class="text-xs text-zinc-500 mt-1">Sistem Pemesanan & Layanan Pengunjung</p>
            </div>

            <div class="w-full sm:max-w-md px-6 py-8 bg-white border border-zinc-200 rounded-md">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
