<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-4 sm:px-6 space-y-8">
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-end gap-4 border-b border-zinc-200 pb-6">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-zinc-900">Ringkasan Operasional</h1>
                <p class="text-sm text-zinc-500 mt-1">Masuk sebagai {{ auth()->user()->name }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('bookings.index') }}" class="px-4 py-2 bg-white border border-zinc-300 text-zinc-700 rounded-md text-sm font-medium hover:bg-zinc-50 transition">
                    Data Pemesanan
                </a>
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('reports.csv') }}" class="px-4 py-2 bg-zinc-900 text-white rounded-md text-sm font-medium hover:bg-zinc-800 transition">
                        Unduh Laporan CSV
                    </a>
                @endif
            </div>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="grid md:grid-cols-3 gap-4">
            <div class="bg-white p-6 rounded-md border border-zinc-200">
                <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">Total Pendapatan</p>
                <p class="text-2xl font-semibold text-zinc-900 mt-2">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</p>
                <p class="text-xs text-zinc-400 mt-1">Dari transaksi paid & used</p>
            </div>
            <div class="bg-white p-6 rounded-md border border-zinc-200">
                <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">Tiket Terjual</p>
                <p class="text-2xl font-semibold text-zinc-900 mt-2">{{ $totalTickets }}</p>
                <p class="text-xs text-zinc-400 mt-1">Total lembar tiket terverifikasi</p>
            </div>
            <div class="bg-white p-6 rounded-md border border-zinc-200">
                <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">Menunggu Verifikasi</p>
                <p class="text-2xl font-semibold text-zinc-900 mt-2">{{ $pendingCount }}</p>
                <p class="text-xs text-zinc-400 mt-1">Transaksi berstatus pending</p>
            </div>
        </div>

        <!-- Transaksi Terbaru -->
        <div class="bg-white rounded-md border border-zinc-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-200 flex justify-between items-center">
                <h2 class="text-sm font-semibold text-zinc-900">5 Transaksi Terbaru</h2>
                <a href="{{ route('bookings.index') }}" class="text-xs font-medium text-zinc-500 hover:text-zinc-900">Lihat semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-zinc-50 border-b border-zinc-200 text-xs uppercase tracking-wider text-zinc-500">
                            <th class="px-6 py-3 font-medium">Kode Booking</th>
                            <th class="px-6 py-3 font-medium">Pengunjung</th>
                            <th class="px-6 py-3 font-medium">Tanggal Kunjungan</th>
                            <th class="px-6 py-3 font-medium">Total</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200">
                        @forelse($recentBookings as $b)
                        <tr class="hover:bg-zinc-50/70">
                            <td class="px-6 py-4 font-mono text-xs font-medium text-zinc-900">{{ $b->booking_code }}</td>
                            <td class="px-6 py-4 text-zinc-700">{{ $b->user->name }}</td>
                            <td class="px-6 py-4 text-zinc-600">{{ $b->visit_date }}</td>
                            <td class="px-6 py-4 font-medium text-zinc-900">Rp{{ number_format($b->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 text-[11px] font-medium uppercase tracking-wide rounded border
                                    {{ $b->status === 'paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}
                                    {{ $b->status === 'used' ? 'bg-zinc-100 text-zinc-600 border-zinc-200' : '' }}
                                    {{ $b->status === 'pending' ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}">
                                    {{ $b->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-zinc-500">Belum ada transaksi tercatat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
