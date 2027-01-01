@extends('layouts.app')

@section('content')

@php
    $photos = collect([$package->cover_image])->merge($package->gallery ?? [])->filter()->take(5);
    $facts = array_filter([
        'Duration' => $package->duration_days . ' days',
        'Difficulty' => $package->difficulty,
        'Max altitude' => $package->max_altitude ? number_format($package->max_altitude) . ' m' : null,
        'Group size' => $package->min_people . ' to ' . $package->max_people,
    ]);
@endphp

    {{-- <section class="hero" style="padding: 3rem 0; background-image: url('{{ $package->cover_image ? Storage::disk('public')->url($package->cover_image) : asset('image/nepal-2.jpg') }}')">
        <div class="container">
            <div class="hero__content">
                <h1 class="hero__title">{{ $package->title }}</h1>
                <p class="hero__subtitle">
                    {{ $package->destination }}, {{ $package->duration_days }} days. Group of {{ $package->min_people }} to {{ $package->max_people }}.
                    @if ($package->difficulty) Difficulty: {{ $package->difficulty }}. @endif
                    @if ($package->max_altitude) Max altitude: {{ number_format($package->max_altitude) }} m. @endif
                </p>
            </div>
        </div>
    </section> --}}

    <section class="pk pk-top">
    <div class="container">
        <h1>{{ $package->title }}</h1>
        <p class="pk-muted">{{ $package->destination }}</p>

        @if ($photos->isNotEmpty())
            <div class="pk-mosaic pk-mosaic--{{ $photos->count() }}">
                @foreach ($photos as $photo)
                    <img src="{{ Storage::disk('public')->url($photo) }}" alt="{{ $package->title }}, photo {{ $loop->iteration }}">
                @endforeach
            </div>
        @endif

        <dl class="pk-facts">
            @foreach ($facts as $label => $value)
                <div>
                    <dt>{{ $label }}</dt>
                    <dd>{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

    <section class="section pk">
        <div class="container pk-layout">
            <div class="pk-main">
                @if ($package->description)
                    <section class="pk-text">{!! str($package->description)->sanitizeHtml() !!}</section>
                @endif

                @foreach (['Highlights' => $package->highlights, 'Included' => $package->inclusions, 'Not included' => $package->exclusions] as $heading => $items)
                    @if ($items)
                        <section>
                            <h2>{{ $heading }}</h2>
                            <ul class="pk-list {{ $heading === 'Not included' ? 'is-excluded' : '' }}">
                                @foreach ($items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                @endforeach

                @if ($package->itineraries->isNotEmpty())
                    <section>
                        <h2>Itinerary</h2>
                        @foreach ($package->itineraries as $day)
                            <details class="pk-item" @if ($loop->first) open @endif>
                                <summary>Day {{ $loop->iteration }}: {{ $day->title }}</summary>
                                <p>{{ $day->description }}</p>
                                <p class="pk-muted">
                                    @if ($day->accommodation) Stay: {{ $day->accommodation }}. @endif
                                    @if ($day->meals) Meals: {{ $day->meals }}. @endif
                                </p>
                            </details>
                        @endforeach
                    </section>
                @endif

                @if ($package->gallery)
                    <section>
                        <h2>Gallery</h2>
                        <div class="pk-gallery">
                            @foreach ($package->gallery as $image)
                                <img src="{{ Storage::disk('public')->url($image) }}" alt="{{ $package->title }}, photo {{ $loop->iteration }}">
                            @endforeach
                        </div>
                    </section>
                @endif

                @if ($package->faqs)
                    <section>
                        <h2>Questions</h2>
                        @foreach ($package->faqs as $faq)
                            <details class="pk-item">
                                <summary>{{ $faq['question'] }}</summary>
                                <p>{{ $faq['answer'] }}</p>
                            </details>
                        @endforeach
                    </section>
                @endif

                @if ($package->cancellation_policy)
                    <section>
                        <h2>Cancellation policy</h2>
                        <p class="pk-text" style="white-space: pre-line">{{ $package->cancellation_policy }}</p>
                    </section>
                @endif
            </div>

            <aside class="pk-booking">
                <p class="pk-muted">From</p>
                <p style="font-size: 1.75rem; font-weight: 800">{{ $package->currency }} {{ number_format($package->price) }}</p>
                <p class="pk-muted">per person</p>

                @if (session('booked'))
                    <p role="status" class="pk-success">Booking request sent. Your reference is {{ session('booked') }}.</p>
                @endif

                @if ($departures->isEmpty())
                    <p style="margin-top: 1rem">No open departures right now. Please check back soon.</p>
                @else
                    <form method="POST" action="{{ route('packages.book', $package) }}">
                        @csrf
                        @foreach ($errors->all() as $error)
                            <p class="pk-error">{{ $error }}</p>
                        @endforeach

                        <label>Departure date
                            <select name="departure_id" required>
                                @foreach ($departures as $d)
                                    <option value="{{ $d->id }}" @selected(old('departure_id') == $d->id)>
                                        {{ $d->start_date->format('j M Y') }}, {{ $d->seatsLeft() }} seats, {{ $package->currency }} {{ number_format($d->price_override ?? $package->price) }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label>Travellers
                            <input type="number" name="travellers" value="{{ old('travellers', $package->min_people) }}" min="{{ $package->min_people }}" max="{{ $package->max_people }}" required>
                        </label>
                        <label>Full name <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required></label>
                        <label>Email <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
                        <label>Phone or WhatsApp <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required></label>
                        <label>Country <input type="text" name="country" value="{{ old('country') }}" autocomplete="country-name" required></label>
                        <label>Special requests <textarea name="special_requests" rows="3">{{ old('special_requests') }}</textarea></label>

                        <button type="submit" class="pk-btn">Send booking request</button>
                        <p class="pk-muted">No payment now. We confirm by email.</p>
                    </form>
                @endif
            </aside>
        </div>
    </section>
@endsection