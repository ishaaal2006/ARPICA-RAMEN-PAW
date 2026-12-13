<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Arpica Ramen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-amber-600 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('dashboard') }}" class="font-bold text-lg tracking-wide">ARPICA RAMEN</a>
            <div class="flex items-center gap-4 text-sm">
                <span>{{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-amber-800 hover:bg-amber-900 px-3 py-1 rounded">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto py-8 px-4 space-y-6">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard Arpica Ramen</h1>
                <p class="text-sm text-gray-500">Halo, {{ auth()->user()->name }} (Role: {{ strtoupper(auth()->user()->role) }})</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('bookings.index') }}" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm">Data Pemesanan</a>
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('facilities.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg text-sm">Kelola Fasilitas</a>
                    <a href="{{ route('reports.csv') }}" class="px-4 py-2 bg-green-600 text-white font-semibold rounded-lg text-sm hover:bg-green-500">
                        Export Laporan CSV
                    </a>
                @endif
            </div>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-amber-500">
                <p class="text-sm text-gray-500">Total Pendapatan (Paid/Used)</p>
                <p class="text-3xl font-extrabold text-gray-800 mt-1">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-blue-500">
                <p class="text-sm text-gray-500">Total Tiket Terjual</p>
                <p class="text-3xl font-extrabold text-gray-800 mt-1">{{ $totalTickets }} Tiket</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-yellow-500">
                <p class="text-sm text-gray-500">Menunggu Pembayaran (Pending)</p>
                <p class="text-3xl font-extrabold text-gray-800 mt-1">{{ $pendingCount }} Transaksi</p>
            </div>
        </div>

        <!-- Transaksi Terbaru -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="p-4 border-b font-semibold text-gray-700">5 Transaksi Terbaru</div>
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3">Kode Booking</th>
                        <th class="p-3">Pengunjung</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($recentBookings as $b)
                    <tr>
                        <td class="p-3 font-mono font-bold text-amber-600">{{ $b->booking_code }}</td>
                        <td class="p-3">{{ $b->user->name }}</td>
                        <td class="p-3">{{ $b->visit_date }}</td>
                        <td class="p-3">Rp{{ number_format($b->total_price, 0, ',', '.') }}</td>
                        <td class="p-3 uppercase text-xs font-semibold">{{ $b->status }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-4 text-center text-gray-500">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>