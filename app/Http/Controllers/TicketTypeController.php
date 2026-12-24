<?php

namespace App\Http\Controllers;

use App\Models\TicketType;
use Illuminate\Http\Request;

class TicketTypeController extends Controller
{
    public function index() {
        $tickets = TicketType::all();
        return view('ticket-types.index', compact('tickets'));
    }
    public function update(Request $request, TicketType $ticketType) {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|integer|min:1000',
            'daily_quota' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);
        $ticketType->update($data);
        return back()->with('success', 'Tarif & kuota tiket berhasil diperbarui.');
    }
}
