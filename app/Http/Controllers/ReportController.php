<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        // Jika role adalah customer, arahkan langsung ke halaman pemesanan tiket pribadinya
        if (Auth::user()->role === 'customer') {
            return redirect()->route('bookings.index');
        }

        $totalRevenue = Booking::whereIn('status', ['paid', 'used'])->sum('total_price');
        $totalTickets = Booking::whereIn('status', ['paid', 'used'])->sum('quantity');
        $pendingCount = Booking::where('status', 'pending')->count();
        $recentBookings = Booking::with(['user', 'ticketType'])->latest()->take(5)->get();

        return view('dashboard', compact('totalRevenue', 'totalTickets', 'pendingCount', 'recentBookings'));
    }

    public function exportCsv()
    {
        $bookings = Booking::with(['user', 'ticketType'])->get();
        $filename = 'laporan-arpica-ramen-' . date('Ymd') . '.csv';

        return response()->streamDownload(function () use ($bookings) {
            $handle = fopen('php://output', 'w');

            // Tambahkan BOM UTF-8 agar terbaca rapi di Excel
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Gunakan titik koma (;) agar otomatis terpisah ke kolom di Excel Indonesia
            fputcsv($handle, [
                'Kode Booking',
                'Nama Pengunjung',
                'Tanggal Kunjungan',
                'Jenis Tiket',
                'Jumlah',
                'Total Harga',
                'Status'
            ], ';');

            foreach ($bookings as $b) {
                fputcsv($handle, [
                    $b->booking_code,
                    $b->user->name,
                    $b->visit_date,
                    $b->ticketType->name,
                    $b->quantity,
                    $b->total_price,
                    $b->status
                ], ';');
            }

            fclose($handle);
        }, $filename);
    }
}
