{{-- =========================================================
     🎯 HERO SECTION — GrowPec Reference-Inspired Redesign
     ========================================================= --}}
<section class="gp-hero-v2 admission-hero-section">
    <div class="container gp-hero-v2-outer">
        <div class="gp-hero-v2-stage">
            <div class="gp-hero-v2-bg" aria-hidden="true"></div>
            <div class="gp-hero-v2-grid">
            {{-- Left Column: Headline, Subcopy, Live Search & Dashed Curve --}}
            <div class="gp-hero-v2-copy">
                <span class="gp-hero-v2-kicker">
                    <i class="bi bi-stars" aria-hidden="true"></i>
                    Explore colleges. Plan your future.
                </span>

                <h1 class="gp-hero-v2-title">
                    It&rsquo;s Easy to Find<br>
                    Your <span class="gp-hero-v2-accent">Dream University</span>
                </h1>

                <p class="gp-hero-v2-subtitle">
                    Explore regular and online universities, compare fees &amp; courses, and get free personal admission guidance in one place.
                </p>

                <form action="{{ route('colleges.regular') }}" method="GET" class="admission-search-box gp-hero-v2-search" id="homeSearchForm">
                    <div class="gp-hero-v2-search-inner">
                        <span class="gp-hero-v2-search-icon" aria-hidden="true">
                            <i class="bi bi-search"></i>
                        </span>

                        <input
                            type="search"
                            name="search"
                            id="homeSearchInput"
                            class="admission-search-input gp-hero-v2-input"
                            placeholder="Search college, course or city..."
                            aria-label="Search college, course or city"
                            autocomplete="off">

                        <button type="submit" class="gp-hero-v2-submit">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <span>Explore</span>
                        </button>
                    </div>

                    <div id="homeSearchResults" class="home-live-search-dropdown d-none"></div>
                </form>

                {{-- Subtle decorative dashed path like reference --}}
                <svg class="gp-hero-v2-arrow" viewBox="0 0 260 66" fill="none" aria-hidden="true">
                    <path d="M6 56C44 6 72 60 118 32C156 9 194 42 248 14" stroke="#94A3B8" stroke-width="1.6" stroke-dasharray="5 5" stroke-linecap="round"/>
                    <path d="M238 11L250 13.5L244 24" stroke="#94A3B8" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            {{-- Right Column: Student Cutout + Gold Disc + Dashed Orbits + Floating Cards --}}
            <div class="gp-hero-v2-visual" aria-label="Smiling Indian college student holding a laptop">
                <div class="gp-hero-v2-orbit gp-hero-v2-orbit-outer" aria-hidden="true"></div>
                <div class="gp-hero-v2-orbit gp-hero-v2-orbit-inner" aria-hidden="true"></div>
                <div class="gp-hero-v2-disc" aria-hidden="true"></div>

                <div class="gp-hero-v2-portrait-wrap">
                    <img
                        class="gp-hero-v2-portrait"
                        src="{{ asset('assets/hero-student.webp') }}"
                        alt="Smiling Indian college student holding a laptop"
                        width="528"
                        height="759"
                        loading="eager"
                        fetchpriority="high"
                        decoding="sync">
                </div>

                {{-- Floating Status Badges (GrowPec-authentic) --}}
                <div class="gp-hero-v2-chip gp-hero-v2-chip-applied">
                    <span class="gp-chip-icon gp-chip-green"><i class="bi bi-check-lg" aria-hidden="true"></i></span>
                    <span class="gp-chip-text">Applied</span>
                </div>

                <div class="gp-hero-v2-chip gp-hero-v2-chip-match">
                    <span class="gp-chip-icon gp-chip-gold"><i class="bi bi-star-fill" aria-hidden="true"></i></span>
                    <span class="gp-chip-text">NAAC A+ Match</span>
                </div>

                <div class="gp-hero-v2-card gp-hero-v2-card-scholarship">
                    <span class="gp-card-badge gp-badge-navy"><i class="bi bi-shield-check" aria-hidden="true"></i></span>
                    <div class="gp-card-body">
                        <strong>Scholarship Eligible</strong>
                        <small>Up to 100% merit waiver</small>
                    </div>
                </div>

                <div class="gp-hero-v2-card gp-hero-v2-card-course">
                    <span class="gp-card-badge gp-badge-green"><i class="bi bi-mortarboard-fill" aria-hidden="true"></i></span>
                    <div class="gp-card-body">
                        <strong>B.Tech &amp; MBA</strong>
                        <small>Top universities shortlisted</small>
                    </div>
                </div>

                <div class="gp-hero-v2-chip gp-hero-v2-chip-counsel">
                    <span class="gp-chip-icon gp-chip-navy"><i class="bi bi-headset" aria-hidden="true"></i></span>
                    <span class="gp-chip-text">Free 1-on-1 Counseling</span>
                </div>
            </div>
        </div>
        </div>

        {{-- Bottom Stats Row — flat directly on white (matching reference UI) --}}
        <div class="gp-hero-v2-stats">
            <div class="gp-hero-v2-stat">
                <span class="gp-stat-box gp-stat-gold"><i class="bi bi-buildings-fill" aria-hidden="true"></i></span>
                <div>
                    <strong>50+</strong>
                    <small>Partner universities</small>
                </div>
            </div>

            <div class="gp-hero-v2-stat">
                <span class="gp-stat-box gp-stat-green"><i class="bi bi-mortarboard-fill" aria-hidden="true"></i></span>
                <div>
                    <strong>200+</strong>
                    <small>Degree programs</small>
                </div>
            </div>

            <div class="gp-hero-v2-stat">
                <span class="gp-stat-box gp-stat-navy"><i class="bi bi-people-fill" aria-hidden="true"></i></span>
                <div>
                    <strong>10K+</strong>
                    <small>Students guided</small>
                </div>
            </div>
        </div>
    </div>
</section>
