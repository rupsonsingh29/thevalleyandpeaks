<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(Request $request, Package $package)
    {
        abort_unless($package->status === 'published', 404);

        $data = $request->validate([
            'departure_id' => ['required', 'integer'],
            'travellers' => ['required', 'integer', 'min:' . $package->min_people, 'max:' . $package->max_people],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:80'],
            'special_requests' => ['nullable', 'string', 'max:2000'],
        ]);

        // Lock the departure so two visitors can't take the same seats.
        $booking = DB::transaction(function () use ($data, $package) {
            $departure = $package->departures()
                ->where('status', 'open')
                ->whereDate('start_date', '>', today())
                ->lockForUpdate()
                ->findOrFail($data['departure_id']);

            if ($data['travellers'] > $departure->seatsLeft()) {
                throw ValidationException::withMessages([
                    'travellers' => "Only {$departure->seatsLeft()} seats are left on this date.",
                ]);
            }

            return Booking::create($data + [
                'package_id' => $package->id,
                'reference' => 'VP-' . Str::upper(Str::random(8)),
                'departure_date' => $departure->start_date,
                'total_price' => ($departure->price_override ?? $package->price) * $data['travellers'],
                'currency' => $package->currency,
                'status' => 'pending',
            ]);
        });

        // A mail failure is logged and does not lose the booking.
        rescue(function () use ($booking, $package) {
            $body = "Booking request {$booking->reference}\n{$package->title}\n"
                . "Departure: {$booking->departure_date->toFormattedDateString()}\n"
                . "Travellers: {$booking->travellers}\nTotal: {$booking->currency} {$booking->total_price}\n";

            Mail::raw($body . "\nWe will confirm by email.", fn ($m) => $m
                ->to($booking->email)->subject("We received your request {$booking->reference}"));

            Mail::raw($body . "\n{$booking->name}, {$booking->email}, {$booking->phone}", fn ($m) => $m
                ->to(config('mail.from.address'))->subject("New booking {$booking->reference}"));
        });

        return back()->with('booked', $booking->reference);
    }
}