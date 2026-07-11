@extends('layouts.app')

@section('content')

<section class="quote-section">
    <div class="quote-container">

        {{-- Header --}}
        <div class="section-header">
            <p class="section-eyebrow">Let's Work Together</p>
            <h1 class="section-title">Book a <em>Shoot</em></h1>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        {{-- Form --}}
        <form action="{{ route('book.submit') }}" method="POST" class="quote-form">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <input type="text"
                           name="name"
                           placeholder="Full Name *"
                           required
                           maxlength="100"
                           value="{{ old('name') }}"
                           class="form-input {{ $errors->has('name') ? 'input-error' : '' }}">
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <input type="email"
                           name="email"
                           placeholder="Email Address *"
                           required
                           maxlength="255"
                           value="{{ old('email') }}"
                           class="form-input {{ $errors->has('email') ? 'input-error' : '' }}">
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <input type="tel"
                           name="phone"
                           placeholder="Phone Number"
                           maxlength="20"
                           value="{{ old('phone') }}"
                           class="form-input">
                </div>
                <div class="form-group">
                    <select name="shoot_type"
                            required
                            class="form-input {{ $errors->has('shoot_type') ? 'input-error' : '' }}">
                        <option value="">Select Shoot Type *</option>
                        @foreach($shootTypes as $type)
                            <option value="{{ $type }}" {{ old('shoot_type') === $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                    @error('shoot_type')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <input type="date"
                           name="date"
                           required
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           value="{{ old('date') }}"
                           class="form-input {{ $errors->has('date') ? 'input-error' : '' }}">
                    @error('date')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <input type="text"
                           name="location"
                           placeholder="Location"
                           maxlength="200"
                           value="{{ old('location') }}"
                           class="form-input">
                </div>
            </div>

            <div class="form-group">
                <textarea name="notes"
                          placeholder="Additional notes or special requests..."
                          rows="5"
                          maxlength="1000"
                          class="form-input form-textarea">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="form-submit">
                Submit Booking Request
            </button>

        </form>

        {{-- Map --}}
        <div class="studio-map">
            <h2 class="map-title">Our Studio Location</h2>
            <p class="map-sub">Visit us or we'll come to you</p>
            <div class="map-wrap">
                <iframe
                    title="Studio Location"
                    src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d1994.5!2d36.8877363!3d-1.2739483!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2ske!4v1700000000000"
                    width="100%"
                    height="100%"
                    style="border:0"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>

    </div>
</section>

@endsection
