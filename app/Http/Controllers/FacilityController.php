<?php
namespace App\Http\Controllers;
use App\Models\Facility;
use App\Models\TicketType;
use Illuminate\Http\Request;

class FacilityController extends Controller {
    public function landing() {
        $facilities = Facility::where('is_active', true)->get();
        $tickets = TicketType::all();
        return view('welcome', compact('facilities', 'tickets'));
    }
    public function index() {
        $facilities = Facility::latest()->get();
        return view('facilities.index', compact('facilities'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|string|max:50',
            'description' => 'required|string',
            'operational_hours' => 'required|string',
            'badge_text' => 'nullable|string|max:30',
        ]);
        Facility::create($data);
        return back()->with('success', 'Fasilitas berhasil ditambahkan.');
    }
    public function update(Request $request, Facility $facility) {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|string|max:50',
            'description' => 'required|string',
            'operational_hours' => 'required|string',
            'badge_text' => 'nullable|string|max:30',
            'is_active' => 'required|boolean',
        ]);
        $facility->update($data);
        return back()->with('success', 'Fasilitas berhasil diperbarui.');
    }
    public function destroy(Facility $facility) {
        $facility->delete();
        return back()->with('success', 'Fasilitas berhasil dihapus.');
    }
}