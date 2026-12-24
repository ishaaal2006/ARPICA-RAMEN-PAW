<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arpica Ramen — Reservasi & Informasi Wisata</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 text-zinc-900 font-sans antialiased">

    <!-- Navbar -->
    <header class="bg-white border-b border-zinc-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-base font-bold tracking-wider text-zinc-900 uppercase">
                ARPICA RAMEN
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm text-zinc-600">
                <a href="#simulasi-tarif" class="hover:text-zinc-900 transition">Tarif Tiket</a>
                <a href="#fasilitas" class="hover:text-zinc-900 transition">Fasilitas</a>
                <a href="#informasi" class="hover:text-zinc-900 transition">Informasi</a>
            </nav>

            <div class="flex items-center gap-3 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-zinc-900 text-white font-medium rounded-md hover:bg-zinc-800 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 text-zinc-700 font-medium hover:text-zinc-900 transition">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-zinc-900 text-white font-medium rounded-md hover:bg-zinc-800 transition">
                            Daftar Akun
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-white border-b border-zinc-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-20 md:py-28">
            <p class="text-xs font-semibold uppercase tracking-widest text-zinc-500 mb-4">
                Portal Resmi Pemesanan & Layanan Pengunjung
            </p>
            <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-zinc-900 leading-tight max-w-3xl">
                Kawasan Wisata Keluarga, Kuliner, dan Akomodasi Terpadu.
            </h1>
            <p class="text-base text-zinc-600 mt-5 max-w-2xl leading-relaxed">
                Lakukan pemesanan tiket masuk secara daring untuk menghindari antrean loket. Tersedia akses terpadu menuju area kuliner, wahana air, penginapan, serta ruang acara.
            </p>
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ auth()->check() ? route('bookings.index') : route('login') }}"
                   class="px-5 py-2.5 bg-zinc-900 text-white text-sm font-medium rounded-md hover:bg-zinc-800 transition">
                    Pesan Tiket Masuk
                </a>
                <a href="#fasilitas"
                   class="px-5 py-2.5 bg-white border border-zinc-300 text-zinc-800 text-sm font-medium rounded-md hover:bg-zinc-50 transition">
                    Lihat Daftar Fasilitas
                </a>
            </div>
        </div>
    </section>

    <!-- Simulasi Tarif Kunjungan -->
    <section id="simulasi-tarif" class="py-16 border-b border-zinc-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="mb-8">
                <h2 class="text-2xl font-semibold tracking-tight text-zinc-900">Simulasi Tarif Kunjungan</h2>
                <p class="text-sm text-zinc-600 mt-1">
                    Tarif tiket masuk menyesuaikan hari kunjungan secara otomatis. Pilih tanggal rencana kedatangan Anda untuk memeriksa tarif yang berlaku.
                    <span class="font-medium text-zinc-900">Tutup setiap hari Jumat.</span>
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-6 items-start">
                <!-- Daftar Harga -->
                <div class="bg-white border border-zinc-200 rounded-md divide-y divide-zinc-200">
                    <div class="px-6 py-4 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-zinc-900">Tiket Masuk Weekday</p>
                            <p class="text-xs text-zinc-500 mt-0.5">Berlaku Senin–Kamis (Jumat Tutup)</p>
                        </div>
                        <span class="text-sm font-semibold text-zinc-900 whitespace-nowrap">Rp10.000 / orang</span>
                    </div>
                    <div class="px-6 py-4 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-zinc-900">Tiket Masuk Weekend</p>
                            <p class="text-xs text-zinc-500 mt-0.5">Berlaku Sabtu–Minggu</p>
                        </div>
                        <span class="text-sm font-semibold text-zinc-900 whitespace-nowrap">Rp15.000 / orang</span>
                    </div>
                    <div class="px-6 py-4 flex items-center justify-between gap-4 bg-zinc-50">
                        <div>
                            <p class="text-sm font-medium text-zinc-700">Hari Jumat</p>
                            <p class="text-xs text-zinc-500 mt-0.5">Hari libur operasional rutin</p>
                        </div>
                        <span class="px-2.5 py-0.5 text-xs font-medium bg-zinc-200 text-zinc-700 rounded">Tutup</span>
                    </div>
                </div>

                <!-- Kalkulator / Simulasi Tanggal -->
                <div class="bg-white border border-zinc-200 rounded-md p-6 space-y-4">
                    <div>
                        <label for="sim-date" class="block text-xs font-medium uppercase tracking-wider text-zinc-500 mb-1.5">
                            Pilih Tanggal Kunjungan
                        </label>
                        <input type="date" id="sim-date" min="{{ date('Y-m-d') }}"
                               class="w-full rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                    </div>

                    <div id="sim-result" class="p-4 bg-zinc-50 border border-zinc-200 rounded-md text-sm text-zinc-600">
                        Silakan pilih tanggal untuk melihat kategori dan tarif tiket.
                    </div>

                    <a id="sim-cta" href="{{ auth()->check() ? route('bookings.index') : route('login') }}"
                       class="block w-full text-center px-5 py-2.5 bg-zinc-900 text-white text-sm font-medium rounded-md hover:bg-zinc-800 transition">
                        Lanjut ke Pemesanan
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Fasilitas -->
    <section id="fasilitas" class="py-16 bg-white border-b border-zinc-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="mb-8">
                <h2 class="text-2xl font-semibold tracking-tight text-zinc-900">Daftar Fasilitas</h2>
                <p class="text-sm text-zinc-600 mt-1">Beragam area rekreasi, kuliner, dan pendukung kenyamanan pengunjung.</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($facilities as $facility)
                    <div class="bg-zinc-50 border border-zinc-200 rounded-md p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="text-xs font-medium uppercase tracking-wider text-zinc-500">
                                    {{ $facility->category }}
                                </span>
                                @if($facility->badge_text)
                                    <span class="px-2 py-0.5 text-[10px] font-medium bg-zinc-900 text-white rounded">
                                        {{ $facility->badge_text }}
                                    </span>
                                @endif
                            </div>
                            <h3 class="text-base font-semibold text-zinc-900">{{ $facility->name }}</h3>
                            <p class="text-sm text-zinc-600 mt-2 leading-relaxed">{{ $facility->description }}</p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-zinc-200 text-xs text-zinc-500">
                            Jam Operasional: <span class="font-medium text-zinc-700">{{ $facility->operational_hours }}</span>
                        </div>
                    </div>
                @empty
                    <div class="sm:col-span-2 lg:col-span-3 p-8 text-center text-sm text-zinc-500 border border-dashed border-zinc-300 rounded-md">
                        Belum ada data fasilitas yang tersedia saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Informasi & Footer -->
    <footer id="informasi" class="py-12 bg-zinc-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row justify-between gap-6 text-sm text-zinc-600">
            <div>
                <p class="font-bold tracking-wider text-zinc-900 uppercase">ARPICA RAMEN</p>
                <p class="mt-1 text-xs text-zinc-500">Portal Resmi Pemesanan Tiket & Informasi Fasilitas Wisata.</p>
            </div>
            <div class="space-y-1 text-xs">
                <p><span class="font-medium text-zinc-800">Hari Operasional:</span> Senin–Kamis & Sabtu–Minggu</p>
                <p><span class="font-medium text-zinc-800">Hari Libur:</span> Setiap Hari Jumat (Tutup)</p>
            </div>
        </div>
    </footer>

    <!-- Script Simulasi Tarif (Termasuk Validasi Libur Hari Jumat) -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const simDate = document.getElementById('sim-date');
            const simResult = document.getElementById('sim-result');
            const simCta = document.getElementById('sim-cta');

            if (!simDate) return;

            simDate.addEventListener('change', function () {
                if (!this.value) {
                    simResult.className = 'p-4 bg-zinc-50 border border-zinc-200 rounded-md text-sm text-zinc-600';
                    simResult.textContent = 'Silakan pilih tanggal untuk melihat kategori dan tarif tiket.';
                    simCta.classList.remove('pointer-events-none', 'opacity-50');
                    return;
                }

                const selectedDate = new Date(this.value + 'T00:00:00');
                const day = selectedDate.getDay(); // 0=Minggu, 1=Senin, ..., 5=Jumat, 6=Sabtu

                if (day === 5) {
                    simResult.className = 'p-4 bg-red-50 border border-red-200 rounded-md text-sm text-red-700 font-medium';
                    simResult.textContent = 'Tutup (Libur Hari Jumat). Silakan pilih tanggal lain.';
                    simCta.classList.add('pointer-events-none', 'opacity-50');
                } else if (day === 0 || day === 6) {
                    simResult.className = 'p-4 bg-zinc-900 border border-zinc-900 rounded-md text-sm text-white';
                    simResult.innerHTML = '<span class="text-zinc-300 text-xs uppercase tracking-wider block mb-0.5">Kategori: Weekend</span><span class="font-semibold text-base">Rp15.000 / orang</span>';
                    simCta.classList.remove('pointer-events-none', 'opacity-50');
                } else {
                    simResult.className = 'p-4 bg-zinc-100 border border-zinc-300 rounded-md text-sm text-zinc-900';
                    simResult.innerHTML = '<span class="text-zinc-500 text-xs uppercase tracking-wider block mb-0.5">Kategori: Weekday</span><span class="font-semibold text-base">Rp10.000 / orang</span>';
                    simCta.classList.remove('pointer-events-none', 'opacity-50');
                }
            });
        });
    </script>
</body>
</html>
