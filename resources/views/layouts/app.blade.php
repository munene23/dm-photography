<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DM Photography</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body>

    <nav class="navbar">
        <div class="nav-logo">DM Photography</div>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'nav-active' : '' }}">Home</a></li>
            <li><a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'nav-active' : '' }}">Portfolio</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'nav-active' : '' }}">About</a></li>
            <li><a href="{{ route('book') }}" class="{{ request()->routeIs('book') ? 'nav-active' : '' }}">Book a Session</a></li>
        </ul>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
    <div class="footer-container">
        <div class="footer-grid">

            {{-- Brand --}}
            <div class="footer-brand">
                <h3 class="footer-logo">DM <em>Photography</em></h3>
                <p class="footer-tagline">
                    Capturing life's most extraordinary moments with artistry, passion, and precision.
                </p>
            </div>

            {{-- Navigate --}}
            <div class="footer-col">
                <h4 class="footer-col-title">Navigate</h4>
                <div class="footer-links">
                    <a href="{{ route('gallery') }}">Gallery</a>
                    <a href="{{ route('book') }}">Book a Shoot</a>
                    <a href="{{ route('quote') }}">Get a Quote</a>
                    <a href="#">About</a>
                </div>
            </div>

            {{-- Contact --}}
            <div class="footer-col">
                <h4 class="footer-col-title">Contact</h4>
                <div class="footer-links">
                    <a href="mailto:hello@dmphotography.com">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        hello@dmphotography.com
                    </a>
                    <a href="tel:+1234567890">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        +1 (234) 567-890
                    </a>
                    <a href="https://www.google.com/maps?q=-1.2739483,36.8877363" target="_blank" rel="noopener noreferrer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        Nairobi, Kenya
                    </a>
                </div>
            </div>

            {{-- Social --}}
            <div class="footer-col">
                <h4 class="footer-col-title">Follow</h4>
                <div class="footer-socials">
                    <a href="#" aria-label="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <a href="#" aria-label="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                    </a>
                    <a href="#" aria-label="Twitter">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
                    </a>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            &copy; {{ date('Y') }} DM Photography. All rights reserved.
        </div>
    </div>
</footer>

    @vite(['resources/js/app.js'])
    @stack('scripts')   {{-- ← add this line --}}
</body>
</html>
