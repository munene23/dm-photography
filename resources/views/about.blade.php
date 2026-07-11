@extends('layouts.app')

@section('content')
    {{-- Hero Text + Staggered Images --}}
    <section class="about-hero">
        <div class="about-hero-inner">

            {{-- Left: Staggered Images --}}
            <div class="about-images">
                <div class="about-img-main">
                    <img src="/images/hero1.jpeg" alt="DM Photography" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div class="about-img-secondary">
                    <img src="/images/hero2.jpeg" alt="DM Photography" style="width:100%;height:100%;object-fit:cover;">
                </div>
            </div>

            {{-- Right: Text --}}
            <div class="about-hero-text">
                <h1 class="about-headline">
                    We don't just capture moments — we craft memories that last a lifetime.
                </h1>
                <p class="about-scroll-hint">
                    <em>Scroll to meet the team ↓</em>
                </p>
                <p class="about-body">
                    At DM Photography, we believe every frame tells a story. Founded in Nairobi, Kenya,
                    we bring artistry, passion, and precision to every shoot — from high-energy sports
                    photography to intimate wedding moments, bold portraits, and everything in between.
                    We don't just point a camera; we listen, we observe, and we wait for the moment
                    that says everything words cannot.
                </p>
            </div>

        </div>
    </section>

    {{-- Our Story --}}
    <section class="about-story">
        <div class="about-story-inner">
            <div class="about-story-text">
                <p class="section-eyebrow">Our Story</p>
                <h2 class="section-title">Passion that became<br><em>a profession.</em></h2>
                <p class="about-body" style="margin-top:1.5rem">
                    What started as a love for freezing fleeting moments grew into a full-service
                    photography studio. Over 8 years, we've photographed 500+ shoots across Kenya and
                    beyond — corporate galas, bush weddings, stadium sports, and quiet studio sessions.
                    Every project sharpens our eye and deepens our commitment to quality.
                </p>
                <p class="about-body" style="margin-top:1rem">
                    Our approach is simple: show up prepared, stay curious, and never leave until we
                    have the shot. The rest is light, timing, and trust.
                </p>
            </div>
            <div class="about-story-img">
                <div class="about-img-placeholder story-placeholder">📷</div>
            </div>
        </div>
    </section>

    {{-- Values --}}
    <section class="about-values">
        <div class="container">
            <div class="section-header">
                <p class="section-eyebrow">What Drives Us</p>
                <h2 class="section-title">Our <em>Values</em></h2>
            </div>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-number">01</div>
                    <h3 class="value-title">Authenticity</h3>
                    <p class="value-desc">
                        We capture people as they are — unposed, unfiltered, and beautifully real.
                        The best photographs are the ones where the subject forgot the camera was there.
                    </p>
                </div>
                <div class="value-card">
                    <div class="value-number">02</div>
                    <h3 class="value-title">Precision</h3>
                    <p class="value-desc">
                        Great photography is 10% inspiration and 90% preparation. We study the light,
                        scout the location, and plan every detail so we're free to react when magic happens.
                    </p>
                </div>
                <div class="value-card">
                    <div class="value-number">03</div>
                    <h3 class="value-title">Connection</h3>
                    <p class="value-desc">
                        Before we pick up a camera, we get to know you. Understanding your story is how
                        we tell it right. Every client relationship is a collaboration, not a transaction.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Team --}}
    <section class="about-team">
        <div class="container">
            <div class="section-header">
                <p class="section-eyebrow">The People Behind the Lens</p>
                <h2 class="section-title">Meet the <em>Team</em></h2>
            </div>
            <div class="team-grid">
                @foreach ([['name' => 'David M.', 'role' => 'Founder & Lead Photographer', 'specialty' => 'Weddings · Portraits'], ['name' => 'Monica K.', 'role' => 'Sports & Events Photographer', 'specialty' => 'Sports · Corporate'], ['name' => 'James O.', 'role' => 'Studio & Product Photographer', 'specialty' => 'Studio · Products']] as $member)
                    <div class="team-card">
                        <div class="team-img-wrap">
                            <div class="team-img-placeholder">📷</div>
                        </div>
                        <div class="team-info">
                            <h3 class="team-name">{{ $member['name'] }}</h3>
                            <p class="team-role">{{ $member['role'] }}</p>
                            <p class="team-specialty">{{ $member['specialty'] }}</p>
                        </div>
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
                Whether it's a wedding, a corporate event, or a personal portrait — let's bring your vision to life.
            </p>
            <div class="hero-actions" style="justify-content:center">
                <a href="{{ route('book') }}" class="btn-primary" style="background:var(--black);color:var(--white)">
                    Book a Shoot
                </a>
                <a href="{{ route('quote') }}" class="btn-outline" style="border-color:#ccc;color:var(--black)">
                    Get a Quote
                </a>
            </div>
        </div>
    </section>
@endsection
