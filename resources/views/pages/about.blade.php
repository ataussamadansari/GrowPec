@extends('layouts.app')

@section('title', 'About Us - GrowPec | Your Career Deserves the Right Choice')

@push('styles')
    @vite(['resources/css/pages/about.css'])
@endpush

@section('content')

{{-- =========================================================
     1. ABOUT HERO
     ========================================================= --}}
<section class="about-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-7 col-lg-7">
                <div class="about-hero-content">
                    <span class="about-eyebrow">
                        <i class="bi bi-mortarboard-fill"></i>
                        About GrowPec
                    </span>

                    <h1>
                        Explore Your Options.
                        <span>Choose Your Next Step.</span>
                    </h1>

                    <p class="about-hero-text">
                        GrowPec helps students explore colleges, courses and study modes
                        in one place. Compare the options that fit your goals, then connect
                        with our team when you need help understanding what to do next.
                    </p>

                    <div class="about-hero-actions">
                        <a href="{{ route('colleges.regular') }}" class="about-primary-btn">
                            <i class="bi bi-search"></i>
                            Explore Colleges
                        </a>

                        <button type="button"
                                class="about-secondary-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#counselingModal">
                            <i class="bi bi-headset"></i>
                            Get Free Counselling
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-5 col-lg-5">
                <div class="about-hero-visual">
                    <div class="about-visual-main">
                        <div class="about-visual-icon">
                            <i class="bi bi-compass"></i>
                        </div>

                        <h3>Make the next step<br>feel clearer.</h3>

                        <p>
                            Explore regular and online colleges, review program details,
                            and ask for guidance when you need it.
                        </p>

                        <div class="about-visual-points">
                            <div class="about-visual-point">
                                <i class="bi bi-check-circle-fill"></i>
                                College & Program Discovery
                            </div>
                            <div class="about-visual-point">
                                <i class="bi bi-check-circle-fill"></i>
                                Admission Guidance
                            </div>
                            <div class="about-visual-point">
                                <i class="bi bi-check-circle-fill"></i>
                                Regular & Online Education Options
                            </div>
                        </div>
                    </div>

                    <div class="about-floating-card">
                        <small>Start exploring</small>
                        <strong>
                            <i class="bi bi-arrow-up-right-circle"></i>
                            Your next step
                        </strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     2. QUICK STATS / VALUE STRIP
     ========================================================= --}}
<section class="about-stats">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="about-stat-card">
                    <div class="about-stat-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <strong>Explore</strong>
                    <span>Colleges</span>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="about-stat-card">
                    <div class="about-stat-icon">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <strong>Compare</strong>
                    <span>Programs</span>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="about-stat-card">
                    <div class="about-stat-icon">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <strong>Get</strong>
                    <span>Guidance</span>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="about-stat-card">
                    <div class="about-stat-icon">
                        <i class="bi bi-globe2"></i>
                    </div>
                    <strong>Choose</strong>
                    <span>Your study mode</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     3. MISSION & VISION
     ========================================================= --}}
<section class="about-section">
    <div class="container">
        <div class="about-section-heading">
            <div class="label">Who We Are</div>
            <h2>Useful Information for a Big Decision</h2>
            <p>
                Finding the right college takes research. GrowPec brings college,
                course and admission information together to help you make a shortlist
                that reflects your interests and priorities.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="about-mission-card">
                    <div class="about-mission-icon">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>
                        Help students explore colleges and programs with clear information
                        and practical guidance, so they can compare options against their
                        own goals, preferences and admission requirements.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-mission-card accent">
                    <div class="about-mission-icon">
                        <i class="bi bi-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>
                        Make education discovery easier to navigate, with regular and
                        online college options, useful program details and a simple way
                        to ask for support before taking the next step.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@if(isset($leadershipMessages) && $leadershipMessages->isNotEmpty())
<section class="leadership-section" id="leadershipMessages" aria-labelledby="leadershipTitle">
    <div class="container">
        <div class="leadership-section-heading">
            <span>Meet Our Leadership</span>
            <h2 id="leadershipTitle">A Message from <em>GrowPec</em></h2>
            <p>Our leadership team shares their vision, values, and commitment towards building a brighter future for every student.</p>
        </div>
        <div class="leadership-message-grid">
            @foreach($leadershipMessages as $leadershipMessage)
            <article class="leadership-message-card leadership-message-card-{{ $leadershipMessage->role }}">
                <div class="leadership-message-card-inner">
                    <div class="leadership-message-portrait">
                        <div class="leadership-message-photo">
                    @if($leadershipMessage->photo_url)
                        <img src="{{ $leadershipMessage->photo_url }}" alt="{{ $leadershipMessage->name }}" loading="lazy">
                    @else
                        <span class="leadership-message-photo-fallback">{{ mb_strtoupper(mb_substr($leadershipMessage->name, 0, 1)) }}</span>
                    @endif
                        </div>
                        <div class="leadership-message-photo-note">
                            <i class="bi bi-mortarboard-fill"></i>
                            <span>{{ $leadershipMessage->role === 'ceo' ? 'Empowering Every Student' : 'Building Better Futures' }}</span>
                        </div>
                    </div>
                    <div class="leadership-message-copy">
                    <span class="leadership-message-role">{{ ucfirst($leadershipMessage->role) }}</span>
                    <h3>{{ $leadershipMessage->name }}</h3>
                    <p class="leadership-message-designation">{{ $leadershipMessage->designation }}</p>
                    <p class="leadership-message-quote">{{ \Illuminate\Support\Str::limit($leadershipMessage->message, 420) }}</p>
                    <div class="leadership-message-footer">
                        <a href="{{ route('leadership-messages.show', $leadershipMessage) }}" class="leadership-message-read">
                            Read their story <i class="bi bi-arrow-right"></i>
                        </a>
                        <div class="leadership-message-signoff">
                            <strong>{{ $leadershipMessage->name }}</strong>
                            <span>{{ $leadershipMessage->designation }}</span>
                        </div>
                    </div>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- =========================================================
     4. HOW GROWPEC HELPS
     ========================================================= --}}
<section class="about-section about-section-light">
    <div class="container">
        <div class="about-section-heading">
            <div class="label">How It Works</div>
            <h2>A Simpler Way to Find Your Next Step</h2>
            <p>
                Start with what you want to study, compare relevant options and reach
                out to the team whenever you want a person to help you move forward.
            </p>
        </div>

        <div class="row g-3">
            <div class="col-lg-4">
                <div class="about-step">
                    <div class="about-step-number">01</div>
                    <h4>Explore</h4>
                    <p>
                        Search colleges, universities, cities and programs that match
                        the direction you are considering.
                    </p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="about-step">
                    <div class="about-step-number">02</div>
                    <h4>Understand</h4>
                    <p>
                        Review available program details, admission information,
                        fees, approvals and other useful college information.
                    </p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="about-step">
                    <div class="about-step-number">03</div>
                    <h4>Get Guidance</h4>
                    <p>
                        When you need help, connect with the GrowPec team for
                        admission-oriented guidance and next-step support.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     5. WHY TRUST GROWPEC
     ========================================================= --}}
<section class="about-section">
    <div class="container">
        <div class="about-trust-box">
            <div class="about-trust-content">
                <h2>Guidance That Keeps Your Goals in View</h2>

                <p>
                    Our goal is not to make the decision for you. It is to make the
                    information easier to understand so you can make a more informed
                    decision for your education journey.
                </p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="about-trust-list">
                            <div class="about-trust-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Student-first college and program discovery experience.</span>
                            </div>
                            <div class="about-trust-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Clear presentation of available college and admission information.</span>
                            </div>
                            <div class="about-trust-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Options across regular and online education.</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="about-trust-list">
                            <div class="about-trust-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Guidance designed to help students understand their choices.</span>
                            </div>
                            <div class="about-trust-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Easy access to college, course and location-based discovery.</span>
                            </div>
                            <div class="about-trust-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Support for students who want help before applying.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     6. WHAT WE OFFER
     ========================================================= --}}
<section class="about-section about-section-light">
    <div class="container">
        <div class="about-section-heading">
            <div class="label">What We Offer</div>
            <h2>More Than Just a College Search</h2>
            <p>
                GrowPec brings several parts of the admission journey together
                so students do not have to start from scratch every time.
            </p>
        </div>

        <div class="row g-3">
            <div class="col-sm-6 col-lg-3">
                <div class="about-service-card">
                    <div class="about-service-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h4>College Discovery</h4>
                    <p>
                        Find colleges and universities by education mode, location
                        and other relevant preferences.
                    </p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="about-service-card">
                    <div class="about-service-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <h4>Program Exploration</h4>
                    <p>
                        Explore degrees, courses and specializations to understand
                        possible academic pathways.
                    </p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="about-service-card">
                    <div class="about-service-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h4>Admission Guidance</h4>
                    <p>
                        Get assistance when you need help understanding your
                        admission journey and next steps.
                    </p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="about-service-card">
                    <div class="about-service-icon">
                        <i class="bi bi-award"></i>
                    </div>
                    <h4>Scholarship Awareness</h4>
                    <p>
                        Understand scholarship and financial-support information
                        where it is available for a college or program.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     7. OUR PRINCIPLES
     ========================================================= --}}
<section class="about-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="about-section-heading text-start mb-0">
                    <div class="label">Our Approach</div>
                    <h2>Built Around Better Decisions</h2>
                    <p>
                        Education choices can feel overwhelming. Our approach is
                        designed around clarity, accessibility and practical support.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="about-value">
                    <div class="about-value-icon">
                        <i class="bi bi-lightbulb"></i>
                    </div>
                    <div>
                        <h5>Clarity First</h5>
                        <p>We aim to present important information in a straightforward format.</p>
                    </div>
                </div>

                <div class="about-value">
                    <div class="about-value-icon">
                        <i class="bi bi-person-heart"></i>
                    </div>
                    <div>
                        <h5>Student Focus</h5>
                        <p>We keep the student's goals and decision-making journey at the center.</p>
                    </div>
                </div>

                <div class="about-value">
                    <div class="about-value-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <h5>Responsible Information</h5>
                        <p>We encourage students to review official college information before applying.</p>
                    </div>
                </div>

                <div class="about-value">
                    <div class="about-value-icon">
                        <i class="bi bi-arrow-up-right-circle"></i>
                    </div>
                    <div>
                        <h5>Next-Step Support</h5>
                        <p>When students need help, we make it easier to connect for guidance.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     8. FINAL CTA
     ========================================================= --}}
<section class="about-section pt-0">
    <div class="container">
        <div class="about-cta">
            <h2>Your Career Deserves the Right Choice</h2>
            <p>
                Start exploring colleges and programs today, or speak with our team
                if you want help understanding your options.
            </p>

            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('colleges.regular') }}" class="btn">
                    <i class="bi bi-search me-1"></i>
                    Explore Colleges
                </a>

                <button type="button"
                        class="btn"
                        data-bs-toggle="modal"
                        data-bs-target="#counselingModal">
                    <i class="bi bi-headset me-1"></i>
                    Get Free Counselling
                </button>
            </div>
        </div>

        <p class="about-disclaimer">
            GrowPec is an education discovery and guidance platform. Students are
            encouraged to verify admission rules, fees, approvals, scholarships and
            other official details directly with the respective institution before
            making an admission or payment decision.
        </p>
    </div>
</section>

@endsection
