{{-- =========================================================
     2. 🎯 PARTNER UNIVERSITIES MARQUEE
     ========================================================= --}}
@if((string) ($siteSettings['features.enable_partner_strip'] ?? '1') === '1')
<section class="partner-strip-section">
    <div class="container text-center mb-3">
        <span class="badge bg-warning-subtle text-dark border px-3 py-2 fw-bold" style="font-size: 0.82rem;">
            <i class="bi bi-patch-check-fill text-warning me-1"></i>
            Explore 50+ Active Partner Universities
        </span>
    </div>

    @if($partners->isNotEmpty())
    <div class="partner-marquee-container">
        <div class="partner-marquee-track">

            {{-- First set --}}
            @foreach($partners as $partner)
            <div class="partner-logo-pill">
                @if($partner->logo)
                <img
                    src="{{ $partner->logo_url }}"
                    alt="{{ $partner->name }}"
                    loading="lazy"
                    decoding="async">
                @else
                <span class="partner-logo-fallback" aria-hidden="true">
                    <i class="bi bi-buildings-fill"></i>
                </span>
                @endif
            </div>
            @endforeach

            {{-- Duplicate set for seamless marquee --}}
            @foreach($partners as $partner)
            <div class="partner-logo-pill">
                @if($partner->logo)
                <img
                    src="{{ $partner->logo_url }}"
                    alt="{{ $partner->name }}"
                    loading="lazy"
                    decoding="async">
                @else
                <span class="partner-logo-fallback" aria-hidden="true">
                    <i class="bi bi-buildings-fill"></i>
                </span>
                @endif
            </div>
            @endforeach

        </div>
    </div>
    @endif
</section>
@endif
