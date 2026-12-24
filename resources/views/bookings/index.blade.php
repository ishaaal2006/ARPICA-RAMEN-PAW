<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-4 sm:px-6 space-y-8">
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-end gap-4 border-b border-zinc-200 pb-6">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-zinc-900">
                    {{ auth()->user()->role === 'customer' ? 'Tiket Saya & Pemesanan Baru' : 'Daftar Pemesanan Tiket' }}
                </h1>
                <p class="text-sm text-zinc-500 mt-1">
                    {{ auth()->user()->role === 'customer'
                        ? 'Pesan tiket masuk daring. Tarif otomatis: Weekday (Sen–Kam) Rp10.000 | Weekend (Sab–Min) Rp15.000.'
                        : 'Pantau, cari, dan kelola status pemesanan tiket pengunjung Arpica Ramen.' }}
                </p>
            </div>
            <span class="px-3 py-1 bg-zinc-100 border border-zinc-200 text-zinc-600 text-xs font-medium rounded-md">
                Tutup setiap hari Jumat
            </span>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-md">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-md">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Pemesanan Baru (Hanya tampil untuk Customer) -->
        @if(auth()->user()->role === 'customer')
            <div class="bg-white border border-zinc-200 rounded-md p-6">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-5">
                    <h2 class="text-sm font-semibold text-zinc-900">Pesan Tiket Masuk Arpica Ramen</h2>
                    <span class="text-xs text-zinc-500">Weekday Rp10.000 &middot; Weekend Rp15.000 &middot; Jumat Tutup</span>
                </div>

                <form action="{{ route('bookings.store') }}" method="POST" class="grid md:grid-cols-3 gap-4 items-start text-sm">
                    @csrf
                    <div>
                        <label for="visit_date" class="block text-xs font-medium uppercase tracking-wider text-zinc-500 mb-1.5">
                            Tanggal Kunjungan
                        </label>
                        <input type="date" id="visit_date" name="visit_date"
                            value="{{ old('visit_date') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                            class="w-full h-10 rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                        <p id="friday-warning" class="hidden text-xs text-red-600 mt-1">
                            Maaf, Arpica Ramen tutup setiap hari Jumat. Silakan pilih tanggal lain.
                        </p>
                        @error('visit_date')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="quantity" class="block text-xs font-medium uppercase tracking-wider text-zinc-500 mb-1.5">
                            Jumlah Pengunjung (Orang)
                        </label>
                        <input type="number" id="quantity" name="quantity"
                            value="{{ old('quantity', 1) }}"
                            min="1" max="50" required
                            class="w-full h-10 rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                        <p id="price-estimate" class="text-xs text-zinc-500 mt-1">
                            Pilih tanggal untuk melihat estimasi total.
                        </p>
                    </div>

                    <div>
                        <label class="hidden md:block text-xs font-medium uppercase tracking-wider mb-1.5 invisible" aria-hidden="true">
                            Aksi
                        </label>
                        <button type="submit" id="submit-booking"
                            class="w-full h-10 px-5 bg-zinc-900 text-white font-medium rounded-md hover:bg-zinc-800 transition flex items-center justify-center">
                            Pesan Tiket Sekarang
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <!-- Filter & Pencarian -->
        <div class="bg-white border border-zinc-200 rounded-md p-4">
            <form action="{{ route('bookings.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 text-sm">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari kode booking (mis. ARP-...) atau nama pelanggan..."
                    class="flex-1 rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">

                <select name="status"
                    class="sm:w-48 rounded-md border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                    <option value="">-- Semua Status --</option>
                    <option value="PENDING" {{ request('status') === 'PENDING' ? 'selected' : '' }}>PENDING</option>
                    <option value="PAID" {{ request('status') === 'PAID' ? 'selected' : '' }}>PAID</option>
                    <option value="CANCELLED" {{ request('status') === 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                </select>

                <button type="submit"
                    class="px-5 py-2 bg-zinc-900 text-white font-medium rounded-md hover:bg-zinc-800 transition whitespace-nowrap">
                    Cari / Filter
                </button>
            </form>
        </div>

        <!-- Tabel Daftar Pemesanan -->
        <div class="bg-white border border-zinc-200 rounded-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-zinc-50 border-b border-zinc-200 text-xs uppercase tracking-wider text-zinc-500">
                            <th class="px-6 py-3 font-medium">Kode Booking</th>
                            <th class="px-6 py-3 font-medium">Pengunjung</th>
                            <th class="px-6 py-3 font-medium">Tanggal Kunjungan</th>
                            <th class="px-6 py-3 font-medium">Kategori & Qty</th>
                            <th class="px-6 py-3 font-medium">Total Bayar</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                            @if(auth()->user()->role === 'staff')                                
                            <th class="px-6 py-3 font-medium text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200">
                        @forelse($bookings as $booking)
                            @php
                                $statusClasses = match(strtoupper($booking->status)) {
                                    'PAID' => 'bg-zinc-900 text-white border-zinc-900',
                                    'CANCELLED' => 'bg-red-50 text-red-700 border-red-200',
                                    default => 'bg-zinc-100 text-zinc-700 border-zinc-200',
                                };
                                $isWeekend = \Carbon\Carbon::parse($booking->visit_date)->isWeekend();
                            @endphp
                            <tr class="hover:bg-zinc-50/70">
                                <td class="px-6 py-4 font-mono text-xs font-semibold text-zinc-900 whitespace-nowrap">
                                    {{ $booking->booking_code }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-zinc-900">{{ $booking->user->name ?? '-' }}</div>
                                    <div class="text-xs text-zinc-500">{{ $booking->user->email ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 text-zinc-700 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($booking->visit_date)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-zinc-700 whitespace-nowrap">
                                    {{ $isWeekend ? 'Weekend' : 'Weekday' }} ({{ $booking->quantity }} tiket)
                                </td>
                                <td class="px-6 py-4 font-semibold text-zinc-900 whitespace-nowrap">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 text-[11px] font-medium uppercase tracking-wide rounded border {{ $statusClasses }}">
                                        {{ strtoupper($booking->status) }}
                                    </span>
                                </td>
                                @if(auth()->user()->role === 'staff')
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <form action="{{ route('bookings.update-status', $booking) }}" method="POST" class="inline-flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()"
                                                class="rounded-md border-zinc-300 text-xs py-1 focus:border-zinc-900 focus:ring-zinc-900">
                                                <option value="PENDING" {{ strtoupper($booking->status) === 'PENDING' ? 'selected' : '' }}>PENDING</option>
                                                <option value="PAID" {{ strtoupper($booking->status) === 'PAID' ? 'selected' : '' }}>PAID</option>
                                                <option value="CANCELLED" {{ strtoupper($booking->status) === 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                                            </select>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ in_array(auth()->user()->role, ['staff']) ? 7 : 6 }}" class="px-6 py-8 text-center text-sm text-zinc-500">
                                    Belum ada data pemesanan tiket.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($bookings->hasPages())
                <div class="px-6 py-4 border-t border-zinc-200">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Script Validasi Libur Hari Jumat & Estimasi Harga (Khusus Customer) -->
    @if(auth()->user()->role === 'customer')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const dateInput = document.getElementById('visit_date');
                const qtyInput = document.getElementById('quantity');
                const warningEl = document.getElementById('friday-warning');
                const estimateEl = document.getElementById('price-estimate');
                const submitBtn = document.getElementById('submit-booking');

                function formatRupiah(number) {
                    return 'Rp ' + number.toLocaleString('id-ID');
                }

                function updateValidationAndEstimate() {
                    if (!dateInput.value) {
                        warningEl.classList.add('hidden');
                        estimateEl.textContent = 'Pilih tanggal untuk melihat estimasi total.';
                        submitBtn.disabled = false;
                        return;
                    }

                    const selectedDate = new Date(dateInput.value + 'T00:00:00');
                    const day = selectedDate.getDay(); // 0=Minggu, 1=Senin, ..., 5=Jumat, 6=Sabtu
                    const qty = Math.max(1, parseInt(qtyInput.value, 10) || 1);

                    if (day === 5) {
                        warningEl.classList.remove('hidden');
                        estimateEl.textContent = 'Hari Jumat libur operasional.';
                        dateInput.value = '';
                        alert('Maaf, Arpica Ramen tutup setiap hari Jumat. Silakan pilih tanggal lain.');
                        return;
                    }

                    warningEl.classList.add('hidden');
                    submitBtn.disabled = false;

                    const isWeekend = (day === 0 || day === 6);
                    const unitPrice = isWeekend ? 15000 : 10000;
                    const label = isWeekend ? 'Weekend' : 'Weekday';
                    const total = unitPrice * qty;

                    estimateEl.textContent = `Estimasi (${label}): ${formatRupiah(total)}`;
                }

                dateInput.addEventListener('change', updateValidationAndEstimate);
                qtyInput.addEventListener('input', updateValidationAndEstimate);
            });
        </script>
    @endif
</x-app-layout>
