<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model {
    protected $fillable = ['booking_code', 'user_id', 'ticket_type_id', 'visit_date', 'quantity', 'unit_price', 'total_price', 'status'];
    public function user() { return $this->belongsTo(User::class); }
    public function ticketType() { return $this->belongsTo(TicketType::class); }
}