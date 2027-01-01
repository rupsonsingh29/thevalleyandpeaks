@extends('layouts.app')

@section('content')
    <section class="hero" style="padding: 3rem 0; background-image: url('{{ asset('image/nepal-2.jpg') }}')">
        <div class="container">
            <div class="hero__content">
                <h1 class="hero__title">Travel Packages</h1>
                <p class="hero__subtitle">Guided trips with day-by-day plans and set departure dates.</p>
            </div>
        </div>
    </section>

    <section class="section pk">
        <div class="container">
            <nav class="pk-filters" aria-label="Package categories">
                <a href="{{ route('packages.index') }}" class="pk-chip {{ $category ? '' : 'is-active' }}">All</a>
                @foreach ($categories as $item)
                    <a href="{{ route('packages.index', ['category' => $item]) }}"
                        class="pk-chip {{ $category === $item ? 'is-active' : '' }}">{{ $item }}</a>
                @endforeach
            </nav>

            <div class="pk-grid">
                @forelse ($packages as $package)
                    <article class="pk-card">
                        @if ($package->cover_image)
                            <img src="{{ Storage::disk('public')->url($package->cover_image) }}" alt="{{ $package->title }}" class="pk-card__img">
                        @else
                            <div class="pk-card__img"></div>
                        @endif
                        <div class="pk-card__body">
                            <p class="pk-muted">{{ $package->duration_days }} days{{ $package->difficulty ? ', ' . $package->difficulty : '' }}</p>
                            <h2 class="pk-card__title"><a href="{{ route('packages.show', $package) }}">{{ $package->title }}</a></h2>
                            <p class="pk-muted">{{ \Illuminate\Support\Str::limit($package->summary, 110) }}</p>
                            <p class="pk-card__price">From <strong>{{ $package->currency }} {{ number_format($package->price) }}</strong> per person</p>
                        </div>
                    </article>
                @empty
                    <p>No packages here yet. Try another category.</p>
                @endforelse
            </div>

            <div style="margin-top: 2.5rem">{{ $packages->links() }}</div>
        </div>
    </section>
@endsection