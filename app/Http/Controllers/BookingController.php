<?php
namespace App\Http\Controllers;
use App\Models\Booking;
use App\Models\TicketType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller {
    public function index(Request $request) {
        $query = Booking::with(['user', 'ticketType']);

        if (auth()->user()->role === 'customer') {
            $query->where('user_id', auth()->id());
        }
        if ($request->filled('search')) {
            $query->where('booking_code', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->orderBy('visit_date', $request->get('sort', 'desc'))->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'visit_date' => 'required|date|after_or_equal:today',
            'quantity' => 'required|integer|min:1|max:50',
        ]);

        $date = Carbon::parse($validated['visit_date']);
        $dayCategory = $date->isWeekend() ? 'weekend' : 'weekday';
        $ticketType = TicketType::where('day_category', $dayCategory)->firstOrFail();

        $bookedToday = Booking::where('visit_date', $validated['visit_date'])
            ->where('status', '!=', 'cancelled')->sum('quantity');

        if (($bookedToday + $validated['quantity']) > $ticketType->daily_quota) {
            return back()->withErrors(['quantity' => 'Kuota tiket pada tanggal tersebut penuh.']);
        }

        $totalPrice = $ticketType->price * $validated['quantity'];

        $booking = Booking::create([
            'booking_code' => 'ARP-' . $date->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => auth()->id(),
            'ticket_type_id' => $ticketType->id,
            'visit_date' => $validated['visit_date'],
            'quantity' => $validated['quantity'],
            'unit_price' => $ticketType->price,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success', "E-Ticket berhasil dibuat! Kode: {$booking->booking_code}");
    }

    public function updateStatus(Request $request, Booking $booking) {
        $request->validate(['status' => 'required|in:pending,paid,used,cancelled']);
        $booking->update(['status' => $request->status]);
        return back()->with('success', "Status tiket {$booking->booking_code} diubah menjadi {$request->status}.");
    }
}