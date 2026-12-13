<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arpica Ramen - Wisata Alam, Kuliner & Rekreasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold text-amber-600 tracking-tight">
                Arpica <span class="text-gray-800">Ramen</span>
            </a>
            <div class="flex items-center gap-4 text-sm font-medium">
                <a href="#fasilitas" class="text-gray-600 hover:text-amber-600">Fasilitas</a>
                <a href="#tiket" class="text-gray-600 hover:text-amber-600">Harga Tiket</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-500">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-amber-600">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-500">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="bg-gradient-to-r from-amber-600 to-orange-500 text-white py-20 px-4">
        <div class="max-w-4xl mx-auto text-center space-y-5">
            <span class="bg-white/20 text-xs uppercase tracking-widest px-3 py-1 rounded-full font-semibold">Destinasi Liburan Keluarga</span>
            <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">Nikmati Serunya Wisata, Kuliner & Menginap di Arpica Ramen</h1>
            <p class="text-amber-100 text-lg max-w-2xl mx-auto">Mulai dari Waterboom, Caffee, Glamping, hingga Villa keluarga. Pesan tiket masuk lebih praktis tanpa antre di loket.</p>
            <div class="pt-3 flex justify-center gap-3">
                <a href="#tiket" class="px-6 py-3 bg-white text-amber-600 font-bold rounded-xl shadow hover:bg-gray-100">Cek Harga Tiket</a>
                <a href="{{ route('bookings.index') }}" class="px-6 py-3 bg-gray-900 text-white font-bold rounded-xl shadow hover:bg-gray-800">Pesan Sekarang</a>
            </div>
        </div>
    </header>

    <!-- Cek Harga Tiket Otomatis & Daftar Tarif -->
    <section id="tiket" class="max-w-4xl mx-auto -mt-10 px-4 relative z-10">
        <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8 border border-gray-100 space-y-6">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Cek Tarif Tiket Masuk Otomatis</h2>
                <div class="flex flex-wrap gap-3 mt-2 text-sm">
                    @foreach($tickets as $t)
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full font-medium">
                            {{ $t->name }}: <strong>Rp{{ number_format($t->price, 0, ',', '.') }}</strong>
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Pilih Tanggal Kunjungan</label>
                    <input type="date" id="visit_date" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}"
                        class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
                </div>
                <div class="bg-amber-50 p-3 rounded-lg border border-amber-200">
                    <span class="block text-xs text-amber-700 font-medium">Tarif Berlaku</span>
                    <span id="price_display" class="text-lg font-extrabold text-amber-800">Memuat tarif...</span>
                </div>
                <div>
                    <a href="{{ route('bookings.index') }}" class="block text-center w-full py-3 bg-amber-600 text-white font-bold rounded-lg hover:bg-amber-500">
                        Lanjut Booking Tiket
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Fasilitas -->
    <section id="fasilitas" class="max-w-6xl mx-auto py-16 px-4">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-extrabold text-gray-800">Fasilitas Unggulan Kami</h2>
            <p class="text-gray-500 mt-2">Beragam wahana dan tempat bersantai untuk segala kebutuhan acara Anda</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($facilities as $f)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="h-40 bg-gradient-to-br from-amber-100 to-orange-100 p-5 flex flex-col justify-between">
                        <div class="flex justify-between items-start">
                            <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 bg-white/80 text-amber-700 rounded-md">
                                {{ $f->category }}
                            </span>
                            @if($f->badge_text)
                                <span class="text-xs font-semibold px-2.5 py-1 bg-amber-600 text-white rounded-full">
                                    {{ $f->badge_text }}
                                </span>
                            @endif
                        </div>
                        <h3 class="text-xl font-extrabold text-gray-800">{{ $f->name }}</h3>
                    </div>
                    <div class="p-5">
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $f->description }}</p>
                    </div>
                </div>
                <div class="px-5 py-3 bg-gray-50 border-t flex justify-between items-center text-xs text-gray-500">
                    <span>Jam Operasional</span>
                    <span class="font-semibold text-gray-800">{{ $f->operational_hours }}</span>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-10 text-gray-500">
                Data fasilitas belum tersedia.
            </div>
            @endforelse
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-8 text-center text-sm">
        <p>&copy; {{ date('Y') }} Arpica Ramen. Sistem Informasi Pemesanan Tiket & Fasilitas Wisata.</p>
    </footer>

    <script>
        async function cekHarga() {
            const dateVal = document.getElementById('visit_date').value;
            const display = document.getElementById('price_display');
            if (!dateVal) return;

            try {
                const res = await fetch(`/api/ticket-price?date=${dateVal}`);
                const data = await res.json();
                const label = data.name || data.type || data.category || (data.price >= 15000 ? 'Tiket Weekend' : 'Tiket Weekday');
                const formatted = new Intl.NumberFormat('id-ID').format(data.price);
                display.textContent = `${label} - Rp${formatted}`;
            } catch (e) {
                display.textContent = 'Rp10.000 (Weekday) / Rp15.000 (Weekend)';
            }
        }
        document.getElementById('visit_date').addEventListener('change', cekHarga);
        cekHarga();
    </script>
</body>
</html>