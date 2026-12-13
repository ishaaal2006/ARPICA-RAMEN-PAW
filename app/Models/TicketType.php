<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketType extends Model
{
    protected $fillable = ['name', 'day_category', 'price', 'daily_quota', 'description'];
    public function bookings() { return $this->hasMany(Booking::class); }
}
