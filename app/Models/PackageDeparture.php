<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageDeparture extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'departure_id');
    }

    public function seatsLeft(): int
    {
        return max(0, $this->seats - (int) $this->bookings()->where('status', '!=', 'cancelled')->sum('travellers'));
    }
}