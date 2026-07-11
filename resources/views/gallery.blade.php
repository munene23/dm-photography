@extends('layouts.app')

@section('content')
    <section class="gallery-section">
        <div class="container">

            {{-- Header --}}
            <div class="section-header">
                <p class="section-eyebrow">Portfolio</p>
                <h1 class="section-title">Our <em>Gallery</em></h1>
            </div>

            {{-- Filter Tabs --}}
            <div class="filter-tabs">
                @foreach ($categories as $cat)
                    <button class="tab-btn {{ $loop->first ? 'active' : '' }}" data-category="{{ $cat }}">
                        {{ ucfirst($cat) }}
                    </button>
                @endforeach
            </div>

            {{-- Photo Grid --}}
            <div class="photo-grid">
                @foreach ($photos as $index => $photo)
                    <div class="photo-card" data-category="{{ $photo['category'] }}" data-index="{{ $index }}"
                        onclick="openLightbox({{ $index }})">

                        @if ($photo['src'])
                            <img src="{{ $photo['src'] }}" alt="{{ $photo['label'] }}" class="photo-img">
                        @else
                            <div class="photo-placeholder">
                                <span class="placeholder-icon">📷</span>
                            </div>
                        @endif

                        <div class="photo-hover">
                            <span class="photo-title">{{ $photo['label'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    {{-- Lightbox --}}
    <div class="lightbox" id="lightbox" onclick="closeLightbox()">

        <button class="lightbox-close" onclick="closeLightbox()">✕</button>

        <button class="lightbox-prev" id="lb-prev" onclick="event.stopPropagation(); navigateLightbox(-1)">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <div class="lightbox-img-wrap" onclick="event.stopPropagation()">
            <img id="lb-img" src="" alt="" class="lightbox-real-img" style="display:none">
            <div class="lightbox-placeholder" id="lb-placeholder">
                <span>📷</span>
                <p id="lb-title"></p>
            </div>
        </div>

        <button class="lightbox-next" id="lb-next" onclick="event.stopPropagation(); navigateLightbox(1)">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <div class="lightbox-counter" id="lb-counter"></div>

    </div>
@endsection

@push('scripts')
    <script>
        // Photo data from PHP
        const allPhotos = @json($photos);
        const categories = @json($categories);

        let activeCategory = 'all';
        let filtered = [...allPhotos];
        let currentIndex = null;

        // ── Filter tabs ──
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                activeCategory = btn.dataset.category;
                filtered = activeCategory === 'all' ? [...allPhotos] :
                    allPhotos.filter(p => p.category === activeCategory);

                document.querySelectorAll('.photo-card').forEach(card => {
                    const match = activeCategory === 'all' || card.dataset.category ===
                        activeCategory;
                    card.classList.toggle('hidden', !match);
                });
            });
        });

        // ── Lightbox ──
        function openLightbox(originalIndex) {
            const photo = allPhotos[originalIndex];
            currentIndex = filtered.findIndex(p => p.label === photo.label && p.category === photo.category);

            renderLightbox();
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = '';
            currentIndex = null;
        }

        function navigateLightbox(dir) {
            const next = currentIndex + dir;
            if (next >= 0 && next < filtered.length) {
                currentIndex = next;
                renderLightbox();
            }
        }

        function renderLightbox() {
            const photo = filtered[currentIndex];

            const img = document.getElementById('lb-img');
            const placeholder = document.getElementById('lb-placeholder');

            if (photo.src) {
                img.src = photo.src;
                img.alt = photo.label;
                img.style.display = 'block';
                placeholder.style.display = 'none';
            } else {
                img.style.display = 'none';
                placeholder.style.display = 'flex';
            }

            document.getElementById('lb-title').textContent = photo.label;
            document.getElementById('lb-counter').textContent =
                photo.label + ' — ' + (currentIndex + 1) + ' / ' + filtered.length;

            document.getElementById('lb-prev').style.display = currentIndex === 0 ? 'none' : 'flex';
            document.getElementById('lb-next').style.display = currentIndex === filtered.length - 1 ? 'none' : 'flex';
        }

        // Keyboard navigation
        document.addEventListener('keydown', e => {
            if (currentIndex === null) return;
            if (e.key === 'ArrowLeft') navigateLightbox(-1);
            if (e.key === 'ArrowRight') navigateLightbox(1);
            if (e.key === 'Escape') closeLightbox();
        });
    </script>
@endpush
