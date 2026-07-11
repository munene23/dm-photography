@extends('layouts.app')

@section('content')
    {{-- Hero --}}
    <section class="hero">
        <div class="hero-bg"
            style="position:absolute;inset:0;background-image:url('/images/hero.jpg');background-size:cover;background-position:center;">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <p class="hero-eyebrow">Capturing Moments That Last Forever</p>
            <h1 class="hero-title">We Don't Take Photos.<br><em>We Tell Stories.</em></h1>
            <div class="hero-actions">
                <a href="{{ route('gallery') }}" class="btn-primary">
                    View Gallery
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
                <a href="{{ route('book') }}" class="btn-outline">Book a Shoot</a>
            </div>
        </div>
    </section>

    {{-- Specialties / Categories --}}
    <section class="specialties">
        <div class="container">
            <div class="section-header">
                <p class="section-eyebrow">Portfolio</p>
                <h2 class="section-title">Our <em>Specialties</em></h2>
            </div>

            <div class="categories-grid">
                @foreach ($categories as $cat)
                    <a href="{{ route('gallery') }}?category={{ $cat['slug'] }}" class="category-card">
                        <img src="{{ $cat['image'] }}" alt="{{ $cat['title'] }}" class="category-img">
                        <div class="category-overlay"></div>
                        <div class="category-label">
                            <h3>{{ $cat['title'] }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                @foreach ($stats as $stat)
                    <div class="stat-item">
                        @if ($stat['icon'] === 'camera')
                            <svg class="stat-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        @elseif($stat['icon'] === 'users')
                            <svg class="stat-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        @elseif($stat['icon'] === 'award')
                            <svg class="stat-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                        @else
                            <svg class="stat-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        @endif
                        <div class="stat-value">{{ $stat['value'] }}</div>
                        <div class="stat-label">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta-section">
        <div class="cta-inner">
            <h2 class="cta-title">
                Ready to Create <em>Something Beautiful?</em>
            </h2>
            <p class="cta-sub">
                Whether it's a wedding, a corporate event, or a personal portrait session — let's bring your vision to life.
            </p>
            <a href="{{ route('quote') }}" class="btn-primary">
                Get a Free Quote
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </section>
@endsection
