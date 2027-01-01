<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->string('category')->toString();

        return view('packages.index', [
            'category' => $category,
            'categories' => Package::published()->distinct()->pluck('category'),
            'packages' => Package::published()
                ->when($category, fn ($q) => $q->where('category', $category))
                ->orderByDesc('is_featured')->latest()
                ->paginate(9)->withQueryString(),
        ]);
    }

    public function show(Package $package)
    {
        abort_unless($package->status === 'published', 404);

        $package->load('itineraries', 'departures');

        $departures = $package->departures->filter(
            fn ($d) => $d->status === 'open' && $d->start_date->isAfter(today()) && $d->seatsLeft() > 0
        );

        return view('packages.show', compact('package', 'departures'));
    }
}