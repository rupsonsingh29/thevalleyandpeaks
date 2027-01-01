<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['departure_date' => 'date'];

    public function package()
    {
        return $this->belongsTo(Package::class)->withTrashed();
    }
}