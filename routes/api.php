<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Facility;
use App\Models\TicketType;
use Carbon\Carbon;

Route::get('/facilities', fn() => response()->json(['status' => 'success', 'data' => Facility::where('is_active', true)->get()]));

Route::get('/ticket-price', function (Request $request) {
    $date = Carbon::parse($request->query('date', now()));
    $category = $date->isWeekend() ? 'weekend' : 'weekday';
    $ticket = TicketType::where('day_category', $category)->first();
    
    return response()->json([
        'date' => $date->toDateString(),
        'category' => $category,
        'ticket_name' => $ticket->name,
        'price' => $ticket->price,
        'daily_quota' => $ticket->daily_quota,
    ]);
});