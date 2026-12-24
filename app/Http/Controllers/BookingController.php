<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TicketType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Booking::with(['user', 'ticketType'])->latest();

        // Jika customer, hanya tampilkan miliknya sendiri
        if ($user->role === 'customer') {
            $query->where('user_id', $user->id);
        }

        // Pencarian kode booking atau nama pelanggan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('bookings.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'customer') {
            abort(403, 'Hanya akun pelanggan yang dapat memesan tiket.');
        }

        $validated = $request->validate([
            'visit_date' => 'required|date|after_or_equal:today',
            'quantity'   => 'required|integer|min:1|max:50',
        ]);

        $visitDate = Carbon::parse($validated['visit_date']);

        // Tolak pemesanan jika jatuh pada hari Jumat (tutup)
        if ($visitDate->isFriday()) {
            return back()
                ->withErrors(['visit_date' => 'Maaf, Arpica Ramen tutup setiap hari Jumat. Silakan pilih tanggal lain.'])
                ->withInput();
        }

        // Tentukan kategori & harga otomatis berdasarkan hari
        $isWeekend = $visitDate->isWeekend(); // Sabtu & Minggu
        $category = $isWeekend ? 'weekend' : 'weekday';

        $ticketType = TicketType::where('name', 'like', "%{$category}%")->first();

        // Fallback harga jika record di database belum sesuai kategori
        $unitPrice = $ticketType ? $ticketType->price : ($isWeekend ? 15000 : 10000);
        $totalPrice = $unitPrice * $validated['quantity'];

        $bookingCode = 'ARP-' . $visitDate->format('Ymd') . '-' . strtoupper(Str::random(4));

        Booking::create([
            'booking_code'   => $bookingCode,
            'user_id'        => auth()->id(),
            'ticket_type_id' => $ticketType?->id,
            'visit_date'     => $visitDate->toDateString(),
            'quantity'       => $validated['quantity'],
            'unit_price'     => $unitPrice,
            'total_price'    => $totalPrice,
            'status'         => 'PENDING',
        ]);

        return redirect()->route('bookings.index')
            ->with('success', "Tiket berhasil dipesan dengan kode {$bookingCode}.");
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        if (auth()->user()->role !== 'staff') {
            abort(403, 'Hanya Staff yang dapat mengubah status pemesanan.');
        }

        $validated = $request->validate([
            'status' => 'required|in:PENDING,PAID,CANCELLED',
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', "Status booking {$booking->booking_code} diperbarui menjadi {$validated['status']}.");
    }

    public function destroy(Booking $booking)
    {
        $user = auth()->user();

        if ($user->role === 'customer' && $booking->user_id !== $user->id) {
            abort(403);
        }

        $booking->delete();

        return back()->with('success', 'Data pemesanan berhasil dihapus.');
    }
}
