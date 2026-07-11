@extends('layouts.app')

@section('content')

<section class="quote-section">
    <div class="quote-container">

        <div class="grid lg:grid-cols-12 gap-12 items-start max-w-7xl mx-auto">

            <!-- Left Column - Information -->
            <div class="lg:col-span-5 lg:sticky lg:top-8">
                <p class="section-eyebrow">Pricing</p>
                <h1 class="section-title">Get a <em>Quote</em></h1>
                <p class="quote-sub">
                    Tell us about your project and we'll send you a custom quote via email within 24 hours.
                </p>

                <div class="mt-12 space-y-10">
                    <div class="flex gap-5">
                        <div class="w-12 h-12 bg-white rounded-2xl shadow flex items-center justify-center text-3xl flex-shrink-0">📸</div>
                        <div>
                            <h4 class="font-semibold text-lg">Professional Photography</h4>
                            <p class="text-gray-600 mt-1">Product, lifestyle, portraits, events, real estate & more</p>
                        </div>
                    </div>

                    <div class="flex gap-5">
                        <div class="w-12 h-12 bg-white rounded-2xl shadow flex items-center justify-center text-3xl flex-shrink-0">🎥</div>
                        <div>
                            <h4 class="font-semibold text-lg">Video Production</h4>
                            <p class="text-gray-600 mt-1">Brand films, commercials, social media content, interviews</p>
                        </div>
                    </div>
                </div>

                <!-- Trust -->
                <div class="mt-16 pt-8 border-t border-gray-200">
                    <p class="text-sm uppercase tracking-widest text-gray-500 mb-4">Trusted by great brands</p>
                    <div class="flex flex-wrap gap-x-8 gap-y-6 text-2xl font-light text-gray-400">
                        <div>BrandX</div>
                        <div>StudioY</div>
                        <div>CoZ</div>
                        <div>LuxeCo</div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Form -->
            <div class="lg:col-span-7">
                <div class="quote-form-card">

                    {{-- Success Message --}}
                    @if(session('success'))
                        <div class="alert-success">
                            🎉 {{ session('success') }}
                        </div>
                    @endif

                    {{-- Form --}}
                    <form action="{{ route('quote.submit') }}" method="POST" class="quote-form">
                        @csrf

                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name <span class="text-red-500">*</span></label>
                                <input type="text"
                                       name="name"
                                       placeholder="Your full name"
                                       required
                                       maxlength="100"
                                       value="{{ old('name') }}"
                                       class="form-input {{ $errors->has('name') ? 'input-error' : '' }}">
                                @error('name')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Email Address <span class="text-red-500">*</span></label>
                                <input type="email"
                                       name="email"
                                       placeholder="your@email.com"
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
                                <label>Phone Number</label>
                                <input type="tel"
                                       name="phone"
                                       placeholder="+1 (555) 123-4567"
                                       maxlength="20"
                                       value="{{ old('phone') }}"
                                       class="form-input">
                            </div>

                            <div class="form-group">
                                <label>Shoot Type <span class="text-red-500">*</span></label>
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

                        <div class="form-group">
                            <label>Budget Range (optional)</label>
                            <input type="text"
                                   name="budget"
                                   placeholder="e.g. $3,000 - $8,000"
                                   maxlength="100"
                                   value="{{ old('budget') }}"
                                   class="form-input">
                        </div>

                        <div class="form-group">
                            <label>Project Details <span class="text-red-500">*</span></label>
                            <textarea name="details"
                                      placeholder="Describe your project: timeline, number of final images/videos, location, style references, mood, any special requirements..."
                                      rows="7"
                                      required
                                      maxlength="2000"
                                      class="form-input form-textarea {{ $errors->has('details') ? 'input-error' : '' }}">{{ old('details') }}</textarea>
                            @error('details')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="form-submit">
                            Request Custom Quote
                        </button>

                        <p class="text-center text-gray-500 text-sm mt-6">
                            You will receive a response within 24 hours • All information is kept confidential
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
