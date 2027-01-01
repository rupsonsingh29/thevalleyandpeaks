<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Package extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'gallery' => 'array',
        'highlights' => 'array',
        'inclusions' => 'array',
        'exclusions' => 'array',
        'faqs' => 'array',
        'is_featured' => 'boolean',
    ];

    public function itineraries()
    {
        return $this->hasMany(PackageItinerary::class)->orderBy('sort');
    }

    public function departures()
    {
        return $this->hasMany(PackageDeparture::class)->orderBy('start_date');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}