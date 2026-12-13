<x-app-layout>
    <div class="max-w-7xl mx-auto py-8 px-4 space-y-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-800">
                {{ auth()->user()->role === 'customer' ? 'Tiket Saya & Pemesanan Baru' : 'Validasi Loket & Data Pemesanan Tiket' }}
            </h1>
        </div>

        @if(session('success'))
            <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 bg-red-100 border border-red-300 text-red-800 rounded-lg text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Pemesanan Tiket Baru (Muncul untuk Customer / Owner) -->
        @if(in_array(auth()->user()->role, ['customer', 'owner']))
        <form action="{{ route('bookings.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow space-y-4 border-l-4 border-amber-500">
            @csrf
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <h2 class="font-bold text-gray-800">Pesan Tiket Masuk Arpica Ramen</h2>
                <span class="text-xs text-gray-500">Tarif otomatis: Weekday Rp10.000 | Weekend Rp15.000</span>
            </div>
            <div class="grid md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Kunjungan</label>
                    <input type="date" name="visit_date" min="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jumlah Pengunjung (Orang)</label>
                    <input type="number" name="quantity" value="1" min="1" max="50" required class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <button type="submit" class="w-full py-2.5 px-4 bg-amber-500 text-black font-semibold rounded-lg text-sm hover:bg-amber-400">
                    Pesan Tiket Sekarang
                </button>
            </div>
        </form>
        @endif

        <!-- Kotak Pencarian & Filter Status -->
        <form method="GET" action="{{ route('bookings.index') }}" class="bg-white p-4 rounded-xl shadow flex flex-col md:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode booking (mis. ARP-...) atau nama pelanggan..." class="flex-1 rounded-lg border-gray-300 text-sm">
            <select name="status" class="rounded-lg border-gray-300 text-sm">
                <option value="">-- Semua Status --</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending (Belum Bayar)</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid (Siap Check-in)</option>
                <option value="used" {{ request('status') == 'used' ? 'selected' : '' }}>Used (Sudah Masuk)</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
            </select>
            <button type="submit" class="px-5 py-2 bg-gray-800 text-white rounded-lg text-sm font-semibold hover:bg-gray-700">
                Cari / Filter
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('bookings.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm text-center">Reset</a>
            @endif
        </form>

        <!-- Tabel Daftar E-Ticket -->
        <div class="bg-white rounded-xl shadow overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-4">Kode Booking</th>
                        <th class="p-4">Pengunjung</th>
                        <th class="p-4">Tanggal Kunjungan</th>
                        <th class="p-4">Kategori & Qty</th>
                        <th class="p-4">Total Bayar</th>
                        <th class="p-4">Status</th>
                        @if(in_array(auth()->user()->role, ['staff', 'owner']))
                            <th class="p-4">Validasi Loket</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($bookings as $booking)
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 font-mono font-bold text-amber-600">{{ $booking->booking_code }}</td>
                        <td class="p-4">
                            <div class="font-semibold">{{ $booking->user->name ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $booking->user->phone ?? $booking->user->email ?? '' }}</div>
                        </td>
                        <td class="p-4">{{ \Carbon\Carbon::parse($booking->visit_date)->format('d M Y') }}</td>
                        <td class="p-4">
                            <span class="capitalize">{{ $booking->ticketType->day_category ?? '-' }}</span>
                            ({{ $booking->quantity }} tiket)
                        </td>
                        <td class="p-4 font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="p-4">
                            @php
                                $badge = match($booking->status) {
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'paid' => 'bg-blue-100 text-blue-800',
                                    'used' => 'bg-green-100 text-green-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    default => 'bg-gray-100 text-gray-800',
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $badge }}">
                                {{ $booking->status }}
                            </span>
                        </td>

                        @if(in_array(auth()->user()->role, ['staff', 'owner']))
                        <td class="p-4">
                            <form action="{{ route('bookings.update-status', $booking) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="rounded-lg border-gray-300 text-xs py-1">
                                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $booking->status == 'paid' ? 'selected' : '' }}>Paid (Lunas)</option>
                                    <option value="used" {{ $booking->status == 'used' ? 'selected' : '' }}>Used (Check-in)</option>
                                    <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="px-3 py-1 bg-amber-500 text-black font-semibold rounded-lg text-xs hover:bg-amber-400">
                                    Update
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-6 text-center text-gray-500">Belum ada data pemesanan tiket.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $bookings->links() }}
    </div>
</x-app-layout>