{{-- =========================================================
     6. 🏙️ TOP CITIES FOR MBA & PGDM
     ========================================================= --}}
<section class="py-5" style="background: var(--bg-light);">
    <div class="container">
        <div class="cities-heading">
            <h3 class="section-title">Top Cities For MBA &amp; PGDM!</h3>
            <div class="cities-heading-line"></div>
        </div>

        <div class="row row-cols-2 row-cols-md-6 g-3 cities-grid">
            @php
            $cityIcons = [
            'new-delhi' => 'bi-building',
            'delhi-ncr' => 'bi-building',
            'bangalore' => 'bi-buildings',
            'bengaluru' => 'bi-buildings',
            'hyderabad' => 'bi-bank',
            'mumbai' => 'bi-building',
            'kolkata' => 'bi-bank2',
            'lucknow' => 'bi-building',
            ];
            @endphp

            @forelse($popularCities as $city)
            @php
            $citySlug = \Illuminate\Support\Str::slug($city->name);
            $cityIcon = $cityIcons[$citySlug] ?? 'bi-buildings';
            @endphp
            <div class="col">
                <a href="{{ route('colleges.regular') }}?cities[]={{ $city->name }}" class="city-card-btn">
                    <div class="city-card-image">
                        @if(!empty($city->image))
                        <img
                            src="{{ asset('storage/' . ltrim($city->image, '/')) }}"
                            alt="{{ $city->name }}"
                            class="city-real-image"
                            loading="lazy"
                            decoding="async">
                        @else
                        <span class="city-icon-badge">
                            <i class="bi {{ $cityIcon }}"></i>
                        </span>
                        @endif
                    </div>
                    <div class="city-card-body">
                        <span class="city-card-name">{{ $city->name }}</span>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-3">Popular cities will appear here soon.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- =========================================================
     7. 🎯 CONNECT WITH A PROGRAM ADVISOR STRIP (Video 0:32)
     ========================================================= --}}
<section class="py-3 bg-white">
    <div class="container">
        <div class="advisor-call-strip shadow-sm d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="text-start">
                <h4 class="fw-bold mb-1">Connect With A Program Advisor For FREE Guidance!</h4>
                <small class="text-white-50">Instant callback & fee comparison across top universities</small>
            </div>
            <a href="tel:{{ $siteSettings['general.support_phone'] ?? '' }}" class="btn-call-gold shadow">
                <i class="bi bi-telephone-outbound-fill me-2"></i> {{ $siteSettings['general.support_phone'] ?? '' }}
            </a>
        </div>
    </div>
</section>

{{-- =========================================================
     9. ✨ WHY CHOOSE GROWPEC
     ========================================================= --}}
<section class="py-5 why-growpec-section">
    <div class="container why-growpec-inner">
        <div class="text-center mb-4">
            <h2 class="why-growpec-title">Why Choose GrowPec?</h2>
            <div class="why-growpec-line"></div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="why-feature-card h-100">
                    <h5>Verified University Data</h5>
                    <p>Direct fees, UGC &amp; AICTE accreditation, and verified placement reports.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="why-feature-card h-100">
                    <h5>Unbiased Comparisons</h5>
                    <p>Compare courses, fees and colleges to make a confident admission decision.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="why-feature-card h-100">
                    <h5>1-on-1 Admission Guidance</h5>
                    <p>Get personalized guidance from experienced counselors for your admission journey.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="why-feature-card h-100">
                    <h5>Scholarship Assistance</h5>
                    <p>Get guidance on merit scholarships and education loan options.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="why-feature-card h-100">
                    <h5>Top University Choices</h5>
                    <p>Explore 50+ active partner universities and browse programs that match your goals.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="why-feature-card h-100">
                    <h5>Career &amp; Placement Support</h5>
                    <p>Get practical career guidance and support throughout your admission journey.</p>
                </div>
            </div>
        </div>
    </div>
</section>
