@extends('layouts.app')

@section('title', ($college->seo_title ?? $college->name . ' — Admission 2025, Courses, Fees, Placements & Brochure') . ' | GrowPec')
@section('meta_description', $college->seo_description ?: ($siteSettings['general.site_description'] ?? ''))

@push('styles')
    @vite(['resources/css/pages/college-show.css'])
@endpush

@section('content')

{{-- ──────────────────────────────────────────────────────────────────
     BREADCRUMB
────────────────────────────────────────────────────────────────── --}}
<div class="bg-light border-bottom py-2 small">
    <div class="container-fluid px-3 px-md-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size:.78rem;">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ $college->isOnline() ? route('colleges.online') : route('colleges.regular') }}"
                        class="text-decoration-none text-muted">
                        {{ $college->isOnline() ? 'Online Universities' : 'Regular Colleges' }}
                    </a>
                </li>
                <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">
                    {{ $college->short_name ?? $college->name }}
                </li>
            </ol>
        </nav>
    </div>
</div>

{{-- ──────────────────────────────────────────────────────────────────
     MOBILE QUICK NAV (horizontal sticky bar)
────────────────────────────────────────────────────────────────── --}}
<div class="c-nav-mobile d-md-none" id="mobileNav" role="navigation" aria-label="Page sections">
    @foreach($quickNav as $i => $nav)
    <a class="c-nav-mobile__link {{ $i === 0 ? 'active' : '' }}"
        data-target="{{ $nav['id'] }}" role="button">
        <i class="bi {{ $nav['icon'] }}"></i>
        <span>{{ $nav['title'] }}</span>
    </a>
    @endforeach
</div>

{{-- ──────────────────────────────────────────────────────────────────
     HERO — Banner · Info · Admission Form
────────────────────────────────────────────────────────────────── --}}
<section class="c-hero">
    <div class="container-fluid px-3 px-md-4" style="max-width:1600px;">
        <div class="row g-4 align-items-start">

            {{-- Left: Banner + Info --}}
            <div class="col-md-8 col-lg-8 col-xl-8">

                {{-- Banner --}}
                <div class="c-banner mb-3">
                    <div class="c-banner__logo">
                        <img src="{{ $college->logo_url }}" alt="{{ $college->name }} logo" loading="eager">
                    </div>
                    <img src="{{ $college->banner_url }}"
                        class="c-banner__img"
                        alt="{{ $college->name }} campus"
                        loading="eager">
                    <span class="c-banner__mode-badge {{ $college->college_mode }}">
                        {{ $college->isOnline() ? '100% Online' : 'Regular Campus' }}
                    </span>
                </div>

                {{-- Badges --}}
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="c-badge c-badge--blue">
                        <i class="bi bi-mortarboard-fill"></i>
                        {{ $college->college_type }} {{ $college->institution_category ?? 'University' }}
                    </span>
                    @if($college->naac_grade)
                    <span class="c-badge c-badge--naac">
                        <i class="bi bi-award-fill"></i>
                        NAAC {{ $college->naac_grade }}
                    </span>
                    @endif
                    @if($college->nirf_rank)
                    <span class="c-badge c-badge--gold">
                        <i class="bi bi-trophy-fill"></i>
                        NIRF Rank {{ $college->nirf_rank }}
                    </span>
                    @endif
                    @if($college->approvals)
                    <span class="c-badge c-badge--green">
                        <i class="bi bi-shield-check"></i>
                        {{ Str::limit($college->approvals, 30) }}
                    </span>
                    @endif
                    <span class="c-badge c-badge--star">
                        <i class="bi bi-star-fill" style="color:var(--gold);"></i>
                        {{ number_format($college->rating, 1) }}
                        <span class="text-muted">({{ number_format($college->reviews_count) }})</span>
                    </span>
                </div>

                {{-- Title --}}
                <h1 class="c-title mb-1">{{ $college->name }}</h1>
                @if($college->short_name && $college->short_name !== $college->name)
                <p class="mb-1" style="color:var(--muted);font-size:.85rem;">({{ $college->short_name }})</p>
                @endif

                {{-- Meta --}}
                <p class="c-subtitle mb-3 d-flex flex-wrap align-items-center gap-2">
                    <span><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $college->city }}, {{ $college->state }}</span>
                    @if($college->university_name)
                    <span class="text-muted">·</span>
                    <span>Affiliated: <strong>{{ $college->university_name }}</strong></span>
                    @endif
                    @if($college->established_year)
                    <span class="text-muted">·</span>
                    <span>Estd. <strong>{{ $college->established_year }}</strong></span>
                    @endif
                    @if($college->website)
                    <span class="text-muted">·</span>
                    <a href="{{ $college->website }}" target="_blank" rel="noopener noreferrer"
                        class="text-decoration-none" style="color:var(--green);">
                        <i class="bi bi-globe2 me-1"></i>Website
                    </a>
                    @endif
                </p>

                {{-- CTA Buttons --}}
                <div class="d-flex flex-wrap gap-2">
                    <a href="tel:{{ $siteSettings['general.support_phone'] ?? '' }}"
                        class="c-btn c-btn--navy">
                        <i class="bi bi-telephone-fill"></i>
                        Get in Touch
                    </a>
                    @if($college->brochure_pdf)
                    <a href="{{ asset('storage/' . $college->brochure_pdf) }}"
                        target="_blank" class="c-btn c-btn--gold">
                        <i class="bi bi-download"></i>
                        Download Brochure
                    </a>
                    @endif
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['general.whatsapp_number'] ?? '919999999999') }}?text={{ urlencode('Hi, I want details about ' . $college->name . ' admission. Please guide me.') }}"
                        target="_blank" class="c-btn c-btn--green">
                        <i class="bi bi-whatsapp"></i>
                        WhatsApp
                    </a>
                    <button type="button" 
                        class="c-btn c-btn--outline btn-add-compare"
                        data-college-id="{{ $college->id }}"
                        data-college-slug="{{ $college->slug }}"
                        data-college-name="{{ $college->short_name ?: $college->name }}"
                        data-college-logo="{{ $college->logo ? (str_starts_with($college->logo, 'http') ? $college->logo : asset('storage/' . $college->logo)) : '' }}"
                        data-full-label="true"
                        onclick="toggleCollegeComparison(this)">
                        <i class="bi bi-arrow-left-right me-1"></i>
                        <span class="compare-btn-text">Add to Compare</span>
                    </button>
                </div>

            </div>

            {{-- Right: Admission Form Card --}}
            <div class="col-md-4 col-lg-4 col-xl-4 c-admission-col" id="admissionForm">
                <div class="c-admission-card" style="position:sticky;top:90px;">
                    <h5 class="fw-800 mb-1" style="color:var(--navy);font-size:1.1rem;font-weight:800;">
                        <i class="bi bi-person-check-fill me-2" style="color:var(--green);"></i>
                        Get Free 1-on-1 Counselling
                    </h5>
                    <p class="text-muted mb-3" style="font-size:.76rem;">
                        Expert counsellors will guide you through admission, fees & scholarships.
                    </p>

                    <form id="leadForm" data-submit-url="{{ route('lead.submit') }}" action="{{ route('lead.submit') }}" method="POST">
                        @csrf
                        <input type="hidden" name="college_id" value="{{ $college->id }}">
                        <input type="hidden" name="source" value="college_detail_page">

                        <div class="mb-2">
                            <input type="text" name="name" class="form-control c-form-field"
                                placeholder="Your Full Name *" required>
                        </div>
                        <div class="mb-2">
                            <input type="tel" name="phone" class="form-control c-form-field"
                                placeholder="WhatsApp Mobile Number *" required>
                        </div>
                        <div class="mb-2">
                            <input type="email" name="email" class="form-control c-form-field"
                                placeholder="Email Address">
                        </div>
                        <div class="mb-2">
                            <select name="course_id" class="form-select c-form-field" required>
                                <option value="">Select Course *</option>
                                @foreach($college->collegeCourses as $cc)
                                <option value="{{ $cc->course_id }}">
                                    {{ $cc->course->name }}
                                    @if($cc->specializationRelation?->name) — {{ $cc->specializationRelation->name }} @endif
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <select name="state" id="formState" class="form-select c-form-field" required>
                                <option value="">Current State *</option>
                                @foreach(\App\Models\State::where('status', true)->orderBy('name')->get() as $st)
                                <option value="{{ $st->name }}" data-id="{{ $st->id }}">{{ $st->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <select name="city" id="formCity" class="form-select c-form-field" required>
                                <option value="">Current City *</option>
                            </select>
                        </div>

                        <div id="leadFormMsg"></div>

                        <button type="submit" id="leadFormBtn" class="c-form-submit">
                            <i class="bi bi-send-fill me-1"></i>
                            Get Free Counselling
                        </button>

                        <p class="text-center text-muted mt-2 mb-0" style="font-size:.7rem;">
                            By submitting you agree to our
                            <a href="#" class="text-dark fw-bold text-decoration-none">Terms of Use</a>
                        </p>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ──────────────────────────────────────────────────────────────────
     MAIN CONTENT — Left Sticky Nav + Content Blocks
────────────────────────────────────────────────────────────────── --}}
<div class="container-fluid px-3 px-md-4 py-4 c-detail-main" style="max-width:1600px;">
    <div class="row g-4">

        {{-- ── LEFT: Fixed Quick Jump Side Drawer ───────────────────── --}}
        <div class="col-md-2 col-lg-2 d-none d-md-block c-quick-jump-col">
            <nav class="c-nav" aria-label="Section navigation">
                <span class="c-nav__label">Quick Jump</span>
                @foreach($quickNav as $i => $nav)
                <a class="c-nav__link {{ $i === 0 ? 'active' : '' }}"
                    data-target="{{ $nav['id'] }}" role="button">
                    <i class="bi {{ $nav['icon'] }}"></i>
                    <span>{{ $nav['title'] }}</span>
                </a>
                @endforeach
            </nav>
        </div>

        {{-- ── RIGHT: Content Blocks ─────────────────────────────────── --}}
        <div class="col-md-10 col-lg-10">

            {{-- ══ 1. KEY HIGHLIGHTS ══════════════════════════════════ --}}
            @if($college->collegeHighlights->count() > 0)
            <div class="c-block" id="sec-highlights">
                <h2 class="c-block__title">
                    <i class="bi bi-star-fill" style="color:var(--gold);"></i>
                    Key Highlights &amp; USPs
                </h2>
                <div class="row g-2">
                    @foreach($college->collegeHighlights->where('status', true) as $hl)
                    <div class="col-md-6">
                        <div class="c-highlight">
                            <i class="bi {{ $hl->icon ?? 'bi-check-circle-fill' }}"></i>
                            <div>
                                <span class="fw-semibold">{{ $hl->title }}</span>
                                @if($hl->value)
                                <span class="text-muted"> — {{ $hl->value }}</span>
                                @endif
                                @if($hl->description)
                                <div class="text-muted small mt-1">{{ $hl->description }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ══ 2. OVERVIEW ══════════════════════════════════════════ --}}
            <div class="c-block" id="sec-overview">
                <h2 class="c-block__title">
                    <i class="bi bi-info-circle-fill" style="color:var(--gold);"></i>
                    About {{ $college->name }}
                </h2>
                <p class="mb-0 text-secondary" style="line-height:1.85;font-size:.9rem;">
                    {{ $college->overview
                        ?? $college->name . ' is a premier institution located in '
                           . $college->city . ', ' . $college->state
                           . '. Offering industry-aligned programmes with experienced faculty, modern research facilities, and dedicated career placement support.' }}
                </p>
            </div>

            {{-- ══ 2. QUICK FACTS TABLE ════════════════════════════════ --}}
            <div class="c-block" id="sec-quickfacts">
                <h2 class="c-block__title">
                    <i class="bi bi-table" style="color:var(--gold);"></i>
                    Quick Facts &amp; Snapshot
                </h2>
                <div class="c-table-scroll">
                    <table class="tbl-yellow">
                        <thead>
                            <tr>
                                <th style="width:38%;">Particulars</th>
                                <th>Statistics &amp; Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-semibold text-muted">Mode of Education</td>
                                <td><strong>{{ ucfirst($college->college_mode) }} Mode</strong></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-muted">{{ $college->institution_category ? $college->institution_category.' Type' : 'Institution Type' }}</td>
                                <td>{{ $college->college_type }} {{ $college->institution_category ?? 'University' }}</td>
                            </tr>
                            @if($college->established_year)
                            <tr>
                                <td class="fw-semibold text-muted">Year of Establishment</td>
                                <td>{{ $college->established_year }}</td>
                            </tr>
                            @endif
                            @if($college->university_name)
                            <tr>
                                <td class="fw-semibold text-muted">Affiliated / Parent University</td>
                                <td>{{ $college->university_name }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td class="fw-semibold text-muted">Approvals &amp; Accreditations</td>
                                <td>
                                    <span class="c-badge c-badge--green">
                                        {{ $college->approvals ?? 'UGC / AICTE / DEB Approved' }}
                                    </span>
                                </td>
                            </tr>
                            @if($college->naac_grade)
                            <tr>
                                <td class="fw-semibold text-muted">NAAC Grade</td>
                                <td>
                                    <strong style="color:var(--green-dk);">{{ $college->naac_grade }}</strong>
                                    @if($college->ugc_approved)
                                    &nbsp;
                                    <span class="c-badge c-badge--green" style="font-size:.65rem;">UGC Approved</span>
                                    @endif
                                </td>
                            </tr>
                            @endif
                            @if($college->nirf_rank)
                            <tr>
                                <td class="fw-semibold text-muted">NIRF Ranking {{ $college->nirf_year ? '(' . $college->nirf_year . ')' : '' }}</td>
                                <td><strong>{{ $college->nirf_rank }}</strong></td>
                            </tr>
                            @endif
                            <tr>
                                <td class="fw-semibold text-muted">Campus Location</td>
                                <td>
                                    {{ $college->city }}, {{ $college->state }}
                                    @if($college->campus_size)
                                    &nbsp;<span class="text-muted small">({{ $college->campus_size }})</span>
                                    @endif
                                </td>
                            </tr>
                            @if($college->entrance_exams)
                            <tr>
                                <td class="fw-semibold text-muted">Entrance Exams Accepted</td>
                                <td>{{ $college->entrance_exams }}</td>
                            </tr>
                            @endif
                            @if($college->highest_package)
                            <tr>
                                <td class="fw-semibold text-muted">Highest Salary Package</td>
                                <td><strong style="color:var(--green);">{{ $college->highest_package }}</strong></td>
                            </tr>
                            @endif
                            @if($college->average_package)
                            <tr>
                                <td class="fw-semibold text-muted">Average Salary Package</td>
                                <td><strong>{{ $college->average_package }}</strong></td>
                            </tr>
                            @endif
                            @if($college->isRegular())
                            <tr>
                                <td class="fw-semibold text-muted">Hostel Facilities</td>
                                <td>
                                    @if($college->has_boys_hostel)
                                    <span class="c-badge c-badge--dark me-1"><i class="bi bi-house"></i> Boys Hostel</span>
                                    @endif
                                    @if($college->has_girls_hostel)
                                    <span class="c-badge c-badge--dark"><i class="bi bi-house-heart"></i> Girls Hostel</span>
                                    @endif
                                    @if(! $college->has_boys_hostel && ! $college->has_girls_hostel)
                                    <span class="text-muted">Day Scholar</span>
                                    @endif
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ══ 3. COURSES, FEES & SPECIALIZATIONS ════════════════ --}}
            @if($college->collegeCourses->count() > 0)
            <div class="c-block" id="sec-courses">
                <h2 class="c-block__title">
                    <i class="bi bi-mortarboard-fill" style="color:var(--gp-purple);"></i>
                    Courses, Fees &amp; Specializations
                </h2>

                @php
                /*
                * One course can have many specializations.
                * Group directly by course so B.Tech is rendered ONCE.
                * Stream is intentionally not displayed or used for grouping.
                */
                $courseGroups = $college->collegeCourses->groupBy(
                fn($cc) => $cc->course_id ?? $cc->course?->id ?? $cc->course?->name ?? 'course'
                );
                @endphp

                @foreach($courseGroups as $courseKey => $courseEntries)

                @php
                $baseCourse = $courseEntries->first();
                $courseModel = $baseCourse->course;

                $programRows = $courseEntries->map(function ($entry) use ($courseModel) {
                    return [
                        'specialization' => $entry->specialization_title,
                        'duration' => $entry->effective_duration ?? $courseModel?->duration ?? 'N/A',
                        'eligibility' => $entry->eligibility ?? '10+2 or Equivalent',
                        'fee_amount' => $entry->fee_amount,
                        'fee_type' => $entry->fee_type,
                    ];
                })
                ->filter(fn($row) => !empty($row['specialization']))
                ->values();

                $stream = $baseCourse->course?->stream?->name ?? 'General';
                $courseName = $courseModel?->name ?? 'Course';
                $courseLevel = $courseModel?->level ?? null;
                $courseDuration = $baseCourse->duration ?? $courseModel?->duration ?? 'N/A';
                $courseEligibility = $baseCourse->eligibility ?? '10+2 or Equivalent';

                $courseType = $courseModel?->degree_type ?? 'Degree';

                /*
                * Entrance exams are stored at COLLEGE level in the current schema,
                * not on college_courses or courses.
                *
                * CollegeController loads the College model normally, so
                * $college->entrance_exams is already available here.
                */
                $entranceExams = $baseCourse->entrance_exam;
                @endphp

                <article class="gp-program-card">

                    {{-- Course header: course name appears ONLY ONCE --}}
                    <div class="gp-program-head">
                        <div class="gp-program-title-wrap">
                            <div class="gp-program-title-row">
                                <h3 class="gp-program-title">{{ $courseName }}</h3>

                            </div>

                            <div class="gp-program-meta">
                                <span>
                                    <i class="bi bi-clock-fill"></i>
                                    {{ $courseDuration }}
                                </span>
                                <span style="fs:h3">
                                    <i class="bi bi-bookmark-fill"></i>
                                    {{ $stream }}
                                </span>
                                <span>
                                    <i class="bi bi-mortarboard-fill"></i>
                                    {{ $courseLevel }}
                                </span>
                            </div>
                        </div>

                        @if($college->brochure_pdf)
                        <a href="{{ asset('storage/' . $college->brochure_pdf) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="gp-brochure-btn">
                            Brochure
                            <i class="bi bi-arrow-right-circle-fill"></i>
                        </a>
                        @endif
                    </div>

                    <div class="gp-program-info">
                        <div>
                            <span class="gp-info-label">Course Type</span>
                            <span class="gp-info-value">{{ $courseType }}</span>
                        </div>

                        <div>
                            <span class="gp-info-label">Entrance Exam</span>
                            <span class="gp-info-value">{{ $entranceExams ?: '—' }}</span>
                        </div>
                    </div>

                    {{-- All specializations of this course stay together --}}
                    <div class="gp-specialization-box">
                        <div class="gp-specialization-heading">
                            <span>{{ $courseName }}</span>
                        </div>

                        <div class="gp-specialization-scroll">
                            <table class="gp-specialization-table">
                                <thead>
                                    <tr>
                                        <th>Specialization</th>
                                        <th>Eligibility</th>
                                        <th>Duration</th>
                                        <th>Fees</th>
                                        <th class="text-center">Explore</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($programRows as $row)
                                    <tr>
                                        <td>
                                            <span class="gp-spec-name">
                                                {{ $row['specialization'] }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $row['eligibility'] }}
                                        </td>

                                        <td>
                                            {{ $row['duration'] }}
                                        </td>

                                        <td>
                                            @if(!empty($row['fee_amount']))
                                            <strong class="gp-fee">
                                                ₹{{ number_format($row['fee_amount']) }}
                                            </strong>
                                            <small class="gp-fee-type">
                                                / {{ match($row['fee_type']) {
                                                            'per_year'     => 'Per Year',
                                                            'per_semester' => 'Per Semester',
                                                            'total_course' => 'Total Course',
                                                            default        => ucwords(str_replace('_', ' ', $row['fee_type'] ?? 'Per Year'))
                                                        } }}
                                            </small>
                                            @else
                                            <span class="gp-fee-na">As per college</span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <a href="#admissionForm" class="gp-apply-btn">
                                                Apply Now
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center gp-empty-row">
                                            Course details will be updated soon.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </article>
                @endforeach
            </div>
            @endif

            {{-- ══ 5. ADMISSION PROCESS ═══════════════════════════════ --}}
            @if($college->admissionSections->count() > 0)
            <div class="c-block" id="sec-admission">
                <h2 class="c-block__title">
                    <i class="bi bi-card-checklist" style="color:var(--green);"></i>
                    Admission Process
                </h2>

                @foreach($college->admissionSections->where('status', true) as $section)
                @if($section->title)
                <h6 class="fw-bold mt-3 mb-2" style="color:var(--navy);font-size:.92rem;">
                    {{ $section->title }}
                </h6>
                @endif
                @if($section->content)
                <p class="text-secondary small mb-2">{!! nl2br(e($section->content)) !!}</p>
                @endif
                @php
                    $sectionItems = $section->items;

                    // The items column may be returned as a JSON string.
                    if (is_string($sectionItems)) {
                        $decodedItems = json_decode($sectionItems, true);

                        if (json_last_error() === JSON_ERROR_NONE) {
                            $sectionItems = $decodedItems;
                        } else {
                            $sectionItems = [$sectionItems];
                        }
                    }

                    // Normalize a single associative item to a list.
                    if (
                        is_array($sectionItems)
                        && (
                            array_key_exists('title', $sectionItems)
                            || array_key_exists('description', $sectionItems)
                        )
                    ) {
                        $sectionItems = [$sectionItems];
                    }

                    // Final safety guard for foreach().
                    if (!is_array($sectionItems)) {
                        $sectionItems = [];
                    }
                @endphp

                @if(!empty($sectionItems))
                @foreach($sectionItems as $idx => $item)
                <div class="c-step">
                    <span class="c-step__num">{{ $idx + 1 }}</span>
                    <div>
                        <div class="fw-semibold text-dark" style="font-size:.88rem;">
                            {{ is_array($item) ? ($item['title'] ?? '') : $item }}
                        </div>
                        @if(is_array($item) && !empty($item['description']))
                        <div class="text-muted small mt-1">{{ $item['description'] }}</div>
                        @endif
                    </div>
                </div>
                @endforeach
                @endif
                @endforeach
            </div>
            @endif

            @if($college->isOnline())
                {{-- ══ ONLINE 5. APPROVALS ══════════════════════════════════════ --}}
                @if($college->accreditations->count() > 0 || !empty($college->approvals) || $college->ugc_approved || $college->naac_grade)
                <div class="c-block" id="sec-accreditations">
                    <h2 class="c-block__title">
                        <i class="bi bi-shield-check" style="color:var(--gold);"></i>
                        Approvals &amp; Government Recognitions
                    </h2>
                    <div class="c-table-scroll">
                        <table class="tbl-yellow">
                            <thead>
                                <tr>
                                    <th>Statutory Body / Authority</th>
                                    <th>Accreditation &amp; Status</th>
                                    <th>Grade / Rank</th>
                                    <th>Year</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($college->accreditations->count() > 0)
                                @foreach($college->accreditations->where('status', true) as $acc)
                                <tr>
                                    <td class="fw-bold">{{ $acc->authority }}</td>
                                    <td>{{ $acc->accreditation }}</td>
                                    <td>
                                        @if($acc->grade)
                                        <span class="c-badge c-badge--green">{{ $acc->grade }}</span>
                                        @elseif($acc->rank)
                                        Rank {{ $acc->rank }}
                                        @else
                                        <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ $acc->year ?? '—' }}</td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td class="fw-bold">UGC-DEB</td>
                                    <td>Recognized for Online &amp; Distance Degree Delivery</td>
                                    <td><span class="c-badge c-badge--green">Approved</span></td>
                                    <td class="text-muted">Valid</td>
                                </tr>
                                @if($college->naac_grade)
                                <tr>
                                    <td class="fw-bold">NAAC</td>
                                    <td>National Assessment &amp; Accreditation Council</td>
                                    <td><span class="c-badge c-badge--naac">{{ $college->naac_grade }}</span></td>
                                    <td class="text-muted">{{ $college->nirf_year ?? 'Current' }}</td>
                                </tr>
                                @endif
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

                {{-- ══ ONLINE 6. LEARNING METHODOLOGY ═══════════════════════════ --}}
                <div class="c-block" id="sec-learning">
                    <h2 class="c-block__title">
                        <i class="bi bi-laptop" style="color:var(--navy);"></i>
                        Online Learning Experience &amp; Pedagogy
                    </h2>
                    <p class="text-muted small mb-3">
                        Designed for working professionals and regular students alike with modern interactive digital learning systems:
                    </p>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6 col-lg-3">
                            <div class="p-3 bg-light rounded-3 text-center h-100">
                                <i class="bi bi-camera-video-fill text-primary fs-3 d-block mb-2"></i>
                                <strong class="d-block small mb-1">Live &amp; Recorded</strong>
                                <span class="text-muted" style="font-size:.78rem;">Live weekend sessions with 24/7 recorded lecture repository</span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="p-3 bg-light rounded-3 text-center h-100">
                                <i class="bi bi-phone-fill text-success fs-3 d-block mb-2"></i>
                                <strong class="d-block small mb-1">Mobile LMS App</strong>
                                <span class="text-muted" style="font-size:.78rem;">Access study materials, e-library &amp; assignments anywhere</span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="p-3 bg-light rounded-3 text-center h-100">
                                <i class="bi bi-people-fill text-warning fs-3 d-block mb-2"></i>
                                <strong class="d-block small mb-1">Dedicated Mentors</strong>
                                <span class="text-muted" style="font-size:.78rem;">Personal academic advisor for continuous guidance and support</span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="p-3 bg-light rounded-3 text-center h-100">
                                <i class="bi bi-award-fill text-danger fs-3 d-block mb-2"></i>
                                <strong class="d-block small mb-1">Industry Projects</strong>
                                <span class="text-muted" style="font-size:.78rem;">Hands-on capstone projects tailored to industry demand</span>
                            </div>
                        </div>
                    </div>

                    @if($college->careerOutcomes->count() > 0)
                    <h6 class="fw-bold text-muted mb-2" style="font-size:.82rem;text-transform:uppercase;letter-spacing:.05em;">Target Career Outcomes</h6>
                    <div class="c-table-scroll">
                        <table class="tbl-yellow">
                            <thead>
                                <tr>
                                    <th>Career Role</th>
                                    <th>Industry</th>
                                    <th>Avg. Salary</th>
                                    <th>Salary Range</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($college->careerOutcomes->where('status', true) as $co)
                                <tr>
                                    <td class="fw-bold">{{ $co->career_role }}</td>
                                    <td class="text-muted small">{{ $co->industry }}</td>
                                    <td><strong style="color:var(--green);">{{ $co->average_salary }}</strong></td>
                                    <td class="text-muted small">{{ $co->salary_range ?? '—' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>

                {{-- ══ ONLINE 7. DEGREE (SAMPLE CERTIFICATE) ═══════════════════ --}}
                @if($college->certificate_url)
                <div class="c-block" id="sec-certificate">
                    <h2 class="c-block__title">
                        <i class="bi bi-patch-check-fill" style="color:var(--green);"></i>
                        Degree Authenticity &amp; Sample Certificate
                    </h2>
                    <p class="text-muted small mb-3">
                        Online degrees awarded by <strong>{{ $college->name }}</strong> are recognized by UGC-DEB and hold equal parity with on-campus conventional degrees for government jobs, corporate employment, and international studies.
                    </p>
                    <div class="c-cert-box text-center p-3 bg-light rounded-3">
                        <img src="{{ $college->certificate_url }}"
                            class="img-fluid rounded shadow-sm"
                            style="max-height:380px;object-fit:contain;"
                            alt="Sample Degree Certificate — {{ $college->name }}">
                    </div>
                </div>
                @endif

                {{-- ══ ONLINE 8. PLACEMENTS & RECRUITERS ═══════════════════════ --}}
                @if($college->placementStats->count() > 0 || $college->recruiters->count() > 0 || !empty($college->highest_package) || !empty($college->average_package))
                <div class="c-block" id="sec-placements">
                    <h2 class="c-block__title">
                        <i class="bi bi-briefcase-fill text-danger"></i>
                        Placement Records &amp; Corporate Partners
                    </h2>
                    @php $stats = $college->placementStats->where('status', true); @endphp
                    @if($stats->count() > 0)
                    <div class="row g-3 mb-4">
                        @foreach($stats as $stat)
                        <div class="col-6 col-md-4 col-xl-3">
                            <div class="c-stat">
                                <div class="c-stat__value">{{ $stat->value }}</div>
                                <div class="c-stat__label">{{ $stat->label }}</div>
                                @if($stat->year || $stat->course)
                                <div class="c-stat__sub">{{ $stat->course ?? '' }} {{ $stat->year ? '(' . $stat->year . ')' : '' }}</div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @elseif(!empty($college->highest_package) || !empty($college->average_package))
                    <div class="row g-3 mb-4">
                        @if($college->highest_package)
                        <div class="col-6 col-md-4">
                            <div class="c-stat">
                                <div class="c-stat__value" style="color:var(--green);">{{ $college->highest_package }}</div>
                                <div class="c-stat__label">Highest Package</div>
                            </div>
                        </div>
                        @endif
                        @if($college->average_package)
                        <div class="col-6 col-md-4">
                            <div class="c-stat">
                                <div class="c-stat__value">{{ $college->average_package }}</div>
                                <div class="c-stat__label">Average Package</div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if($college->recruiters->count() > 0)
                    <h6 class="fw-bold text-muted mb-3" style="font-size:.78rem;letter-spacing:.05em;text-transform:uppercase;">
                        Top Hiring Companies
                    </h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($college->recruiters->where('status', true) as $rec)
                        <div class="c-recruiter">
                            @if($rec->logo_url)
                            <img src="{{ $rec->logo_url }}" alt="{{ $rec->name }}">
                            @else
                            <i class="bi bi-building text-muted"></i>
                            @endif
                            {{ $rec->name }}
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endif

                {{-- ══ ONLINE 9. FEE & EMI PLANS ═══════════════════════════════ --}}
                <div class="c-block" id="sec-fee-emi">
                    <h2 class="c-block__title">
                        <i class="bi bi-credit-card-2-front" style="color:var(--green-dk);"></i>
                        Fee Structure &amp; Flexible No-Cost EMI Options
                    </h2>
                    <p class="text-muted small mb-3">
                        Online education at <strong>{{ $college->name }}</strong> is designed to be affordable with convenient zero-cost EMI financing options and semester-wise installments.
                    </p>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 bg-white h-100 shadow-sm">
                                <span class="badge bg-success mb-2">0% Interest</span>
                                <h6 class="fw-bold mb-1">No-Cost Monthly EMI</h6>
                                <p class="text-muted small mb-2">Pay your program tuition in easy installments starting as low as ₹2,500/month.</p>
                                <span class="text-success small fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Zero hidden charges</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 bg-white h-100 shadow-sm">
                                <span class="badge bg-primary mb-2">Semester Plan</span>
                                <h6 class="fw-bold mb-1">Semester-wise Payments</h6>
                                <p class="text-muted small mb-2">Flexible installment schedules aligned with academic examination terms.</p>
                                <span class="text-primary small fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Pre-session payment facility</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 bg-white h-100 shadow-sm">
                                <span class="badge bg-warning text-dark mb-2">Education Loan</span>
                                <h6 class="fw-bold mb-1">Quick Loan Assistance</h6>
                                <p class="text-muted small mb-2">Instant loan sanctions through partner NBFCs and nationalized banks with minimal documentation.</p>
                                <span class="text-dark small fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>100% paperless approval</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-3" style="background:#EBF7ED;border:1px solid #C4E7CA;">
                        <div>
                            <strong class="d-block" style="color:var(--green-dk);">Want to check your EMI eligibility for this university?</strong>
                            <span class="text-muted small">Our academic counselors provide instant eligibility and loan assistance for free.</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-success px-3 fw-bold" onclick="document.getElementById('admissionForm')?.scrollIntoView({behavior:'smooth'})">
                            Check EMI Eligibility
                        </button>
                    </div>
                </div>

            @else
                {{-- ══ REGULAR MODE ═════════════════════════════════════════════ --}}

                {{-- ══ REGULAR 5. SCHOLARSHIPS ═════════════════════════════════ --}}
                @if(($college->scholarships?->count() ?? 0) > 0)
                <div class="c-block" id="sec-scholarships">
                    <h2 class="c-block__title">
                        <i class="bi bi-award-fill" style="color:var(--gold);"></i>
                        Scholarships &amp; Financial Support
                    </h2>

                    <div class="c-table-scroll">
                        <table class="tbl-yellow">
                            <thead>
                                <tr>
                                    <th>Scholarship Name</th>
                                    <th>Eligibility</th>
                                    <th>Criteria</th>
                                    <th>Amount / Waiver</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($college->scholarships->where('status', true) as $sch)
                                <tr>
                                    <td class="fw-bold">{{ $sch->name }}</td>
                                    <td class="text-muted small">{{ $sch->eligibility ?? '—' }}</td>
                                    <td class="text-muted small">{{ $sch->criteria ?? '—' }}</td>
                                    <td>
                                        <strong style="color:var(--green);">{{ $sch->display_amount }}</strong>
                                        @if($sch->description)
                                        <div class="text-muted small">{{ $sch->description }}</div>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

                {{-- ══ REGULAR 6. PLACEMENTS ═══════════════════════════════════ --}}
                @if($college->placementStats->count() > 0 || $college->recruiters->count() > 0 || !empty($college->highest_package) || !empty($college->average_package))
                <div class="c-block" id="sec-placements">
                    <h2 class="c-block__title">
                        <i class="bi bi-briefcase-fill text-danger"></i>
                        Placement Records &amp; Top Recruiters
                    </h2>

                    @php $stats = $college->placementStats->where('status', true); @endphp
                    @if($stats->count() > 0)
                    <div class="row g-3 mb-4">
                        @foreach($stats as $stat)
                        <div class="col-6 col-md-4 col-xl-3">
                            <div class="c-stat">
                                <div class="c-stat__value">{{ $stat->value }}</div>
                                <div class="c-stat__label">{{ $stat->label }}</div>
                                @if($stat->year || $stat->course)
                                <div class="c-stat__sub">{{ $stat->course ?? '' }} {{ $stat->year ? '(' . $stat->year . ')' : '' }}</div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @elseif(!empty($college->highest_package) || !empty($college->average_package))
                    <div class="row g-3 mb-4">
                        @if($college->highest_package)
                        <div class="col-6 col-md-4">
                            <div class="c-stat">
                                <div class="c-stat__value" style="color:var(--green);">{{ $college->highest_package }}</div>
                                <div class="c-stat__label">Highest Package</div>
                            </div>
                        </div>
                        @endif
                        @if($college->average_package)
                        <div class="col-6 col-md-4">
                            <div class="c-stat">
                                <div class="c-stat__value">{{ $college->average_package }}</div>
                                <div class="c-stat__label">Average Package</div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if($college->recruiters->count() > 0)
                    <h6 class="fw-bold text-muted mb-3" style="font-size:.78rem;letter-spacing:.05em;text-transform:uppercase;">
                        Top Hiring Companies
                    </h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($college->recruiters->where('status', true) as $rec)
                        <div class="c-recruiter">
                            @if($rec->logo_url)
                            <img src="{{ $rec->logo_url }}" alt="{{ $rec->name }}">
                            @else
                            <i class="bi bi-building text-muted"></i>
                            @endif
                            {{ $rec->name }}
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endif

                {{-- ══ REGULAR 7. CAMPUS INFRASTRUCTURE & FACILITIES ═══════════ --}}
                @if($college->collegeFacilities->count() > 0 || $college->has_boys_hostel || $college->has_girls_hostel || $college->campus_size)
                <div class="c-block" id="sec-facilities">
                    <h2 class="c-block__title">
                        <i class="bi bi-buildings-fill" style="color:#0EA5E9;"></i>
                        Campus Infrastructure &amp; Facilities
                    </h2>

                    @if($college->collegeFacilities->count() > 0)
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($college->collegeFacilities->where('status', true) as $fac)
                        <span class="c-badge c-badge--dark p-2">
                            <i class="bi {{ $fac->icon ?? 'bi-check-circle' }}" style="color:var(--navy);"></i>
                            {{ $fac->name }}
                        </span>
                        @endforeach
                    </div>
                    @else
                    <div class="d-flex flex-wrap gap-2">
                        <span class="c-badge c-badge--dark p-2"><i class="bi bi-wifi" style="color:var(--navy);"></i> High-Speed Wi-Fi</span>
                        <span class="c-badge c-badge--dark p-2"><i class="bi bi-book" style="color:var(--green);"></i> Digital Library</span>
                        @if($college->has_boys_hostel)
                        <span class="c-badge c-badge--dark p-2"><i class="bi bi-house"></i> Boys Hostel</span>
                        @endif
                        @if($college->has_girls_hostel)
                        <span class="c-badge c-badge--dark p-2"><i class="bi bi-house-heart" style="color:#ef4444;"></i> Girls Hostel</span>
                        @endif
                        <span class="c-badge c-badge--dark p-2"><i class="bi bi-cup-hot" style="color:var(--gold);"></i> Cafeteria</span>
                        <span class="c-badge c-badge--dark p-2"><i class="bi bi-trophy" style="color:var(--gold);"></i> Sports Arena</span>
                        <span class="c-badge c-badge--dark p-2"><i class="bi bi-hospital" style="color:#0EA5E9;"></i> Medical Centre</span>
                        <span class="c-badge c-badge--dark p-2"><i class="bi bi-pc-display" style="color:var(--navy);"></i> Computer Labs</span>
                    </div>
                    @endif
                </div>
                @endif

                {{-- ══ REGULAR 8. RANKINGS & ACCREDITATIONS ════════════════════ --}}
                @if($college->accreditations->count() > 0 || !empty($college->approvals) || $college->nirf_rank || $college->naac_grade)
                <div class="c-block" id="sec-accreditations">
                    <h2 class="c-block__title">
                        <i class="bi bi-trophy" style="color:var(--gold);"></i>
                        Rankings &amp; Accreditations
                    </h2>
                    <div class="c-table-scroll">
                        <table class="tbl-yellow">
                            <thead>
                                <tr>
                                    <th>Ranking / Accreditation Body</th>
                                    <th>Accreditation &amp; Status</th>
                                    <th>Grade / Rank</th>
                                    <th>Year</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($college->nirf_rank)
                                <tr>
                                    <td class="fw-bold">NIRF</td>
                                    <td>National Institutional Ranking Framework</td>
                                    <td><span class="c-badge c-badge--gold">Rank {{ $college->nirf_rank }}</span></td>
                                    <td class="text-muted">{{ $college->nirf_year ?? 'Current' }}</td>
                                </tr>
                                @endif
                                @if($college->naac_grade)
                                <tr>
                                    <td class="fw-bold">NAAC</td>
                                    <td>National Assessment &amp; Accreditation Council</td>
                                    <td><span class="c-badge c-badge--naac">{{ $college->naac_grade }}</span></td>
                                    <td class="text-muted">Current</td>
                                </tr>
                                @endif
                                @if($college->accreditations->count() > 0)
                                @foreach($college->accreditations->where('status', true) as $acc)
                                <tr>
                                    <td class="fw-bold">{{ $acc->authority }}</td>
                                    <td>{{ $acc->accreditation }}</td>
                                    <td>
                                        @if($acc->grade)
                                        <span class="c-badge c-badge--green">{{ $acc->grade }}</span>
                                        @elseif($acc->rank)
                                        Rank {{ $acc->rank }}
                                        @else
                                        <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ $acc->year ?? '—' }}</td>
                                </tr>
                                @endforeach
                                @elseif(!empty($college->approvals))
                                <tr>
                                    <td class="fw-bold">Approvals</td>
                                    <td>Government Recognized</td>
                                    <td><span class="c-badge c-badge--green">{{ $college->approvals }}</span></td>
                                    <td class="text-muted">Valid</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            @endif

            {{-- ══ 12. FAQs ══════════════════════════════════════════ --}}
            @php $dbFaqs = $college->collegeFaqs->where('status', true); @endphp
            @if($dbFaqs->count() > 0)
            <div class="c-block" id="sec-faqs">
                <h2 class="c-block__title">
                    <i class="bi bi-question-circle-fill" style="color:var(--gold);"></i>
                    Frequently Asked Questions
                </h2>
                <div class="accordion" id="faqAccordion">
                    @foreach($dbFaqs as $idx => $faq)
                    <div class="accordion-item" style="border:1px solid var(--border);border-radius:var(--radius-sm);margin-bottom:6px;overflow:hidden;">
                        <h3 class="accordion-header">
                            <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }} fw-semibold {{ $idx === 0 ? 'faq-first-open' : '' }}"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq_{{ $faq->id }}"
                                aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                style="font-size:.88rem;">
                                {{ $faq->question }}
                            </button>
                        </h3>
                        <div id="faq_{{ $faq->id }}"
                            class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-secondary" style="font-size:.86rem;line-height:1.75;">
                                {!! nl2br(e($faq->answer)) !!}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ══ 12.1. STUDENT REVIEWS & RATINGS ════════════════════ --}}
            <div class="c-block" id="sec-reviews">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <div>
                        <h2 class="c-block__title mb-1">
                            <i class="bi bi-star-half" style="color:var(--gold);"></i>
                            Student Reviews & Ratings
                        </h2>
                        <p class="text-muted small mb-0">Genuine ratings and campus experiences shared by students and visitors</p>
                    </div>
                    <a href="#reviewFormCard" class="btn btn-outline-primary rounded-pill px-3 py-2 fw-semibold" style="font-size:.82rem;">
                        <i class="bi bi-pencil-square me-1"></i> Write a Review
                    </a>
                </div>

                {{-- Success Flash Alert --}}
                @if(session('review_success'))
                <div class="alert alert-success d-flex align-items-center gap-2 p-3 mb-4 rounded-3 border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    <div>
                        <strong>Success!</strong> {{ session('review_success') }}
                    </div>
                </div>
                @endif

                {{-- Errors Alert --}}
                @if($errors->has('reviewer_name') || $errors->has('email') || $errors->has('rating') || $errors->has('review') || $errors->has('website_hp'))
                <div class="alert alert-danger p-3 mb-4 rounded-3 border-0 shadow-sm">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please check the form errors:</div>
                    <ul class="mb-0 small ps-3">
                        @foreach(['reviewer_name', 'email', 'rating', 'review', 'website_hp'] as $f)
                            @error($f)
                                <li>{{ $message }}</li>
                            @enderror
                        @endforeach
                    </ul>
                </div>
                @endif

                @php
                    $approvedList = $college->approvedReviews;
                    $totalApproved = $approvedList->count();
                    $avgScore = $totalApproved > 0 ? round($approvedList->avg('rating'), 1) : round($college->rating ?: 4.5, 1);
                    $starCounts = [
                        5 => $approvedList->where('rating', 5)->count(),
                        4 => $approvedList->where('rating', 4)->count(),
                        3 => $approvedList->where('rating', 3)->count(),
                        2 => $approvedList->where('rating', 2)->count(),
                        1 => $approvedList->where('rating', 1)->count(),
                    ];
                @endphp

                {{-- Aggregate Metrics Card --}}
                <div class="c-reviews-summary-card">
                    <div class="row align-items-center g-4">
                        <div class="col-md-4">
                            <div class="c-rating-score-box">
                                <div class="c-rating-big-num mb-1">{{ number_format($avgScore, 1) }}</div>
                                <div class="text-warning mb-2" style="font-size:1.25rem;">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($avgScore))
                                            <i class="bi bi-star-fill"></i>
                                        @elseif($i - 0.5 <= $avgScore)
                                            <i class="bi bi-star-half"></i>
                                        @else
                                            <i class="bi bi-star text-muted" style="opacity:.35;"></i>
                                        @endif
                                    @endfor
                                </div>
                                <div class="text-muted small fw-semibold mb-2">
                                    Based on <strong class="text-dark">{{ $totalApproved }}</strong> {{ Str::plural('verified review', $totalApproved) }}
                                </div>
                                <div>
                                    <span class="badge px-3 py-1 rounded-pill" style="background:#ECFDF5;color:#059669;border:1px solid rgba(5,150,105,0.2);font-size:0.75rem;">
                                        <i class="bi bi-shield-check me-1"></i> 100% Genuine & Moderated
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="px-md-2">
                                @foreach([5, 4, 3, 2, 1] as $star)
                                    @php
                                        $cnt = $starCounts[$star];
                                        $pct = $totalApproved > 0 ? round(($cnt / $totalApproved) * 100) : 0;
                                    @endphp
                                    <div class="c-rating-meter-row">
                                        <span style="min-width:55px;">{{ $star }} <i class="bi bi-star-fill text-warning ms-1"></i></span>
                                        <div class="c-rating-meter-bar">
                                            <div class="c-rating-meter-fill" style="width: {{ $pct }}%;"></div>
                                        </div>
                                        <span style="min-width:38px;text-align:right;">{{ $pct }}%</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-3 text-center text-md-end mt-3 mt-md-0">
                            <a href="#reviewFormCard" class="btn text-white fw-bold rounded-pill px-4 py-2 w-100 shadow-sm" style="font-size:.88rem;background:linear-gradient(135deg, var(--navy) 0%, #1e40af 100%);border:none;">
                                <i class="bi bi-pencil-square me-1"></i> Rate This College
                            </a>
                            <div class="text-muted mt-2 small" style="font-size:.75rem;">
                                <i class="bi bi-shield-lock me-1"></i>No login required
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Approved Reviews List --}}
                <div class="c-reviews-feed mb-4">
                    @forelse($approvedList as $review)
                    <div class="c-review-card">
                        <div class="d-flex align-items-start gap-3">
                            <div class="c-review-avatar">
                                {{ strtoupper(substr($review->reviewer_name, 0, 1)) }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                    <div>
                                        <h4 class="h6 mb-0 fw-bold text-dark d-inline-block">{{ $review->reviewer_name }}</h4>
                                        @if($review->course)
                                        <span class="badge bg-light text-secondary border ms-1" style="font-size:.7rem;font-weight:600;">
                                            <i class="bi bi-mortarboard me-1"></i>{{ $review->course }}
                                        </span>
                                        @endif
                                        <span class="badge px-2 py-1 rounded-pill ms-1" style="background:#ECFDF5;color:#059669;border:1px solid rgba(5,150,105,0.2);font-size:.68rem;font-weight:600;">
                                            <i class="bi bi-shield-check me-1"></i>Verified Review
                                        </span>
                                    </div>
                                    <span class="text-muted small" style="font-size:.76rem;">
                                        {{ $review->created_at ? $review->created_at->diffForHumans() : 'Recently' }}
                                    </span>
                                </div>
                                <div class="text-warning mb-2 d-flex align-items-center" style="font-size:.88rem;">
                                    @for($s = 1; $s <= 5; $s++)
                                        <i class="bi {{ $s <= $review->rating ? 'bi-star-fill' : 'bi-star text-muted' }}" style="{{ $s > $review->rating ? 'opacity:.3;' : '' }}"></i>
                                    @endfor
                                    <span class="text-dark fw-bold ms-1" style="font-size:.82rem;">{{ number_format($review->rating, 1) }}</span>
                                </div>
                                <p class="text-secondary mb-0" style="font-size:.92rem;line-height:1.65;">
                                    "{{ $review->review }}"
                                </p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 px-3 bg-white rounded-4 border mb-3 shadow-sm" style="border-radius:24px;">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:60px;height:60px;background:#FFFBEB;color:#F59E0B;">
                            <i class="bi bi-chat-heart-fill fs-2"></i>
                        </div>
                        <h4 class="fw-bold mt-1 mb-1 text-dark h5">Be the First to Review</h4>
                        <p class="text-muted small mb-4" style="max-width:460px;margin:0 auto;font-size:0.92rem;">
                            No visitor reviews yet for {{ $college->name }}. Share your genuine insights about academics, faculty, placements, or admission guidance!
                        </p>
                        <a href="#reviewFormCard" class="btn btn-outline-primary rounded-pill px-4 fw-semibold" style="font-size:0.88rem;">
                            <i class="bi bi-pencil-square me-1"></i> Write the First Review
                        </a>
                    </div>
                    @endforelse
                </div>

                {{-- Write a Review Form Card --}}
                <div class="c-review-form-card" id="reviewFormCard">
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center shadow-sm" style="width:42px;height:42px;background:linear-gradient(135deg, var(--navy) 0%, #1e40af 100%);">
                            <i class="bi bi-pencil-fill fs-6"></i>
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-0 text-dark">Share Your Experience with {{ $college->name }}</h3>
                            <div class="text-muted small">Help prospective students make informed admission decisions (No login required)</div>
                        </div>
                    </div>

                    <form action="{{ route('college.reviews.store', $college->slug) }}" method="POST" id="collegeReviewForm">
                        @csrf

                        {{-- Invisible Honeypot Anti-Spam Field --}}
                        <input type="text" name="website_hp" value="" class="c-honeypot-field" tabindex="-1" autocomplete="off">

                        {{-- Interactive Star Rating --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-dark d-block mb-2">
                                Overall Rating <span class="text-danger">*</span>
                            </label>
                            <div class="d-flex align-items-center">
                                <div class="star-rating-widget" id="starRatingWidget">
                                    <input type="radio" id="star5" name="rating" value="5" {{ old('rating') == 5 ? 'checked' : '' }} required>
                                    <label for="star5" title="5 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="star4" name="rating" value="4" {{ old('rating') == 4 ? 'checked' : '' }}>
                                    <label for="star4" title="4 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="star3" name="rating" value="3" {{ old('rating') == 3 ? 'checked' : '' }}>
                                    <label for="star3" title="3 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="star2" name="rating" value="2" {{ old('rating') == 2 ? 'checked' : '' }}>
                                    <label for="star2" title="2 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="star1" name="rating" value="1" {{ old('rating') == 1 ? 'checked' : '' }}>
                                    <label for="star1" title="1 star"><i class="bi bi-star-fill"></i></label>
                                </div>
                                <span class="c-rating-hint" id="ratingHintText">Select star rating</span>
                            </div>
                            @error('rating')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-dark mb-1">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="reviewer_name" class="form-control rounded-3 @error('reviewer_name') is-invalid @enderror"
                                    value="{{ old('reviewer_name') }}" placeholder="e.g. Rahul Sharma" required minlength="2" maxlength="100">
                                @error('reviewer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-dark mb-1">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email" class="form-control rounded-3 @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="e.g. rahul@example.com" required maxlength="150">
                                <div class="form-text" style="font-size:.74rem;">
                                    <i class="bi bi-shield-lock text-success me-1"></i>Kept private, never published
                                </div>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-dark mb-1">
                                    Course / Degree <span class="text-muted fw-normal">(Optional)</span>
                                </label>
                                <input type="text" name="course" class="form-control rounded-3 @error('course') is-invalid @enderror"
                                    value="{{ old('course') }}" placeholder="e.g. MBA, B.Tech, Online MCA" maxlength="120">
                                @error('course')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-bold small text-dark mb-0">
                                    Detailed Feedback & Review <span class="text-danger">*</span>
                                </label>
                                <span class="text-muted small fw-semibold" id="collegeReviewCharCounter" style="font-size:.75rem;">0 / 1500 chars (min 15)</span>
                            </div>
                            <textarea name="review" rows="4" class="form-control rounded-3 @error('review') is-invalid @enderror"
                                placeholder="Describe faculty support, infrastructure, course curriculum, placements, LMS experience, or admission guidance..."
                                required minlength="15" maxlength="1500">{{ old('review') }}</textarea>
                            @error('review')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-2">
                            <div class="d-flex align-items-center gap-2 text-muted" style="font-size:.76rem;">
                                <i class="bi bi-shield-check text-success fs-6"></i>
                                <span>Reviews are moderated by administrators prior to public display to ensure authenticity.</span>
                            </div>
                            <button type="submit" class="btn text-white rounded-pill px-4 py-2 fw-bold shadow-sm" id="submitReviewBtn" style="font-size:.9rem;background:linear-gradient(135deg, var(--navy) 0%, #1e40af 100%);border:none;">
                                <i class="bi bi-send-fill me-1"></i> Submit Review
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ══ 13. RELATED COLLEGES ═══════════════════════════════ --}}
            @if($relatedColleges->count() > 0)
            <div class="c-block">
                <h2 class="c-block__title">
                    <i class="bi bi-buildings" style="color:var(--navy);"></i>
                    Similar Colleges in {{ $college->state }}
                </h2>
                <div class="row g-3">
                    @foreach($relatedColleges as $rc)
                    <div class="col-sm-6 col-md-4">
                        <a href="{{ route('college.show', $rc->slug) }}" class="c-related-card">
                            <img src="{{ $rc->banner_url }}" alt="{{ $rc->name }}" loading="lazy">
                            <div class="c-related-card__body">
                                <div class="c-related-card__name">{{ $rc->name }}</div>
                                <div class="c-related-card__meta">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                    {{ $rc->city }}, {{ $rc->state }}
                                </div>
                                <div class="mt-1 d-flex align-items-center gap-2">
                                    <span class="c-badge c-badge--blue" style="font-size:.66rem;">{{ $rc->college_type }}</span>
                                    <span style="font-size:.76rem;color:var(--gold);">
                                        <i class="bi bi-star-fill"></i> {{ number_format($rc->rating, 1) }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>{{-- end col-lg-10 --}}
    </div>{{-- end row --}}
</div>{{-- end container --}}

@push('scripts')
    @vite(['resources/js/pages/college-show.js'])
@endpush

@endsection
