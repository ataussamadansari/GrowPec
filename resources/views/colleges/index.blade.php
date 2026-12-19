@extends('layouts.app')

@section('title', $pageTitle . ' - GrowPec')

@push('styles')
    @vite(['resources/css/pages/college-index.css'])
@endpush

@section('content')

<!-- Header Banner -->
<div class="listing-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small text-white-50">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-warning text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $pageTitle }}</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-1">{{ $pageTitle }}</h2>
        <p class="text-white-50 small mb-0">Showing {{ $colleges->total() }} institutes matching your criteria</p>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">

        <!-- Left Filter Sidebar -->
        <div class="col-lg-3">
            <form action="{{ url()->current() }}" method="GET" id="filterForm">
                <div id="mobileFilterPanel" class="mobile-filter-panel">
                    <div class="filter-sidebar shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-funnel-fill text-warning me-1"></i> Filter By</h6>
                            <a href="{{ url()->current() }}" class="text-danger small fw-bold text-decoration-none">Reset All</a>
                        </div>

                        <!-- Search Input -->
                        <div class="mb-3">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Search college, city...">
                            </div>
                        </div>

                        <!-- 1. Degree Level -->
                        <div class="filter-group">
                            <div class="filter-title">1. Education Level</div>
                            <div class="filter-options">
                                @foreach(['UG' => 'Undergraduate (UG)', 'PG' => 'Postgraduate (PG)', 'Diploma' => 'Diploma', 'PhD' => 'Ph.D. / Doctorate', 'Certificate' => 'Certificate'] as $val => $label)
                                <div class="form-check mb-1">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="levels[]" value="{{ $val }}" id="level_{{ $val }}" {{ in_array($val, (array)request('levels')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="level_{{ $val }}">{{ $label }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 2. Academic Stream -->
                        <div class="filter-group">
                            <div class="filter-title">2. Stream</div>
                            <input type="text" class="form-control form-control-sm filter-inner-search" placeholder="Search stream..." data-target="#streamFilterOptions">
                            <div class="filter-options" id="streamFilterOptions">
                                @foreach($allStreams as $st)
                                <div class="form-check mb-1 filter-item-row">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="streams[]" value="{{ $st->slug }}" id="stream_{{ $st->id }}" {{ in_array($st->slug, (array)request('streams')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="stream_{{ $st->id }}">{{ $st->name }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 3. Course -->
                        <div class="filter-group">
                            <div class="filter-title">3. Course / Program</div>
                            <input type="text" class="form-control form-control-sm filter-inner-search" placeholder="Search course (e.g. BCA, MBA)..." data-target="#courseFilterOptions">
                            <div class="filter-options" id="courseFilterOptions">
                                @foreach($allCourses as $c)
                                <div class="form-check mb-1 filter-item-row">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="courses[]" value="{{ $c->slug }}" id="course_{{ $c->id }}" {{ in_array($c->slug, (array)request('courses')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="course_{{ $c->id }}">{{ $c->name }} <small class="text-muted">({{ $c->level }})</small></label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 4. Degree Type -->
                        <div class="filter-group">
                            <div class="filter-title">4. Degree Type</div>
                            <div class="filter-options">
                                @foreach(['Degree' => 'Degree Program', 'Diploma' => 'Diploma Program', 'Certificate' => 'Certificate Program'] as $dtVal => $dtLabel)
                                <div class="form-check mb-1">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="degree_types[]" value="{{ $dtVal }}" id="dt_{{ $dtVal }}" {{ in_array($dtVal, (array)request('degree_types')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="dt_{{ $dtVal }}">{{ $dtLabel }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 5. Course Duration -->
                        @if($allDurations->count() > 0)
                        <div class="filter-group">
                            <div class="filter-title">5. Course Duration</div>
                            <div class="filter-options">
                                @foreach($allDurations as $dur)
                                <div class="form-check mb-1">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="durations[]" value="{{ $dur }}" id="dur_{{ $loop->index }}" {{ in_array($dur, (array)request('durations')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="dur_{{ $loop->index }}">{{ $dur }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- 6. State -->
                        <div class="filter-group">
                            <div class="filter-title">6. State</div>
                            <input type="text" class="form-control form-control-sm filter-inner-search" placeholder="Search state..." data-target="#stateFilterOptions">
                            <div class="filter-options" id="stateFilterOptions">
                                @foreach($allStates as $state)
                                <div class="form-check mb-1 filter-item-row">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="states[]" value="{{ $state }}" id="state_{{ $loop->index }}" {{ in_array($state, (array)request('states')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="state_{{ $loop->index }}">{{ $state }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 7. City -->
                        <div class="filter-group">
                            <div class="filter-title">7. City</div>
                            <input type="text" class="form-control form-control-sm filter-inner-search" placeholder="Search city..." data-target="#cityFilterOptions">
                            <div class="filter-options" id="cityFilterOptions">
                                @foreach($allCities as $city)
                                <div class="form-check mb-1 filter-item-row">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="cities[]" value="{{ $city }}" id="city_{{ $loop->index }}" {{ in_array($city, (array)request('cities')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="city_{{ $loop->index }}">{{ $city }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 8. College Type -->
                        <div class="filter-group">
                            <div class="filter-title">8. College Ownership</div>
                            <div class="filter-options">
                                @foreach(['Govt' => 'Government University', 'Private' => 'Private University', 'Deemed' => 'Deemed University', 'Autonomous' => 'Autonomous Institute'] as $tVal => $tLabel)
                                <div class="form-check mb-1">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="types[]" value="{{ $tVal }}" id="type_{{ $tVal }}" {{ in_array($tVal, (array)request('types')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="type_{{ $tVal }}">{{ $tLabel }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 9. Fee Range -->
                        <div class="filter-group">
                            <div class="filter-title">9. Annual Fee Range</div>
                            <div class="filter-options">
                                @php
                                $feeOptions = [
                                'under_1l' => 'Less than ₹1 Lac',
                                '1l_to_2l' => '₹1 Lac - ₹2 Lac',
                                '2l_to_3l' => '₹2 Lac - ₹3 Lac',
                                '3l_to_5l' => '₹3 Lac - ₹5 Lac',
                                '5l_to_10l' => '₹5 Lac - ₹10 Lac',
                                'above_10l' => 'Greater than ₹10+ Lac',
                                ];
                                @endphp
                                @foreach($feeOptions as $fVal => $fLabel)
                                <div class="form-check mb-1">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="fee_ranges[]" value="{{ $fVal }}" id="fee_{{ $fVal }}" {{ in_array($fVal, (array)request('fee_ranges')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="fee_{{ $fVal }}">{{ $fLabel }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 10. Hostel Facilities -->
                        <div class="filter-group">
                            <div class="filter-title">10. Hostel Facilities</div>
                            <div class="form-check mb-1">
                                <input class="form-check-input filter-checkbox" type="checkbox" name="boys_hostel" value="1" id="boys_hostel" {{ request('boys_hostel') ? 'checked' : '' }}>
                                <label class="form-check-label" for="boys_hostel"><i class="bi bi-house text-primary me-1"></i> Boys Hostel</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input filter-checkbox" type="checkbox" name="girls_hostel" value="1" id="girls_hostel" {{ request('girls_hostel') ? 'checked' : '' }}>
                                <label class="form-check-label" for="girls_hostel"><i class="bi bi-house-heart text-danger me-1"></i> Girls Hostel</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-purple btn-sm w-100 mt-3 fw-bold">Apply Filters</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Right Results Listing -->
        <div class="col-lg-9">
        
            <!-- 1. Active Filter Chips Bar -->
            @if(!empty($activeFilterChips))
            <div class="active-chips-bar bg-white p-3 px-4 rounded-4 border shadow-sm mb-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="small fw-bold text-dark me-1">
                            <i class="bi bi-funnel-fill text-primary me-1"></i>Active Filters ({{ count($activeFilterChips) }}):
                        </span>
                        @foreach($activeFilterChips as $chip)
                        <a href="{{ $chip['remove_url'] }}" class="active-filter-chip badge text-decoration-none" title="Remove {{ $chip['label'] }}">
                            <span>{{ $chip['label'] }}</span>
                            <i class="bi bi-x-circle-fill ms-1"></i>
                        </a>
                        @endforeach
                    </div>
                    <div>
                        <a href="{{ url()->current() }}" class="btn btn-sm btn-outline-danger py-1 px-3 small rounded-pill fw-semibold">
                            <i class="bi bi-trash3 me-1"></i>Clear All
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- 🎯 LIST OF COLLEGES (NEW HORIZONTAL CARD DESIGN) -->
            @forelse($colleges as $college)
            <div class="college-horizontal-card shadow-sm">
                <div class="row g-0 align-items-center">

                    <!-- Left: College Thumbnail Image -->
                    <div class="col-md-4 p-3">
                        <a href="{{ route('college.show', $college->slug) }}">
                            <img src="{{ $college->banner_url }}" class="college-thumb-img" alt="{{ $college->name }}">
                        </a>
                    </div>

                    <!-- Right: Content Information -->
                    <div class="col-md-8 p-3 pe-md-4">

                        <!-- College Name -->
                        <h4 class="college-card-title mb-2">
                            <a href="{{ route('college.show', $college->slug) }}" class="text-decoration-none">
                                {{ $college->name }}
                            </a>
                        </h4>

                        <!-- Location & Ownership Row -->
                        <div class="d-flex flex-wrap align-items-center gap-3 text-secondary small mb-3">
                            <span>
                                <i class="bi bi-geo-alt me-1 text-danger"></i> {{ $college->city }}, {{ $college->state }}
                            </span>
                            <span>
                                <i class="bi bi-flag me-1 text-primary"></i> {{ $college->college_type }} {{ $college->institution_category ?? 'University' }}
                            </span>
                        </div>

                        <!-- Stats Badge Pills -->
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <div class="badge-pill-item">
                                <i class="bi bi-bar-chart-line text-muted me-1"></i> Total Course: {{ $college->collegeCourses->count() }}
                            </div>
                            @if($college->established_year)
                            <div class="badge-pill-item">
                                <i class="bi bi-gear text-muted me-1"></i> Estd. year: {{ $college->established_year }}
                            </div>
                            @endif
                        </div>

                        <!-- Action Buttons Bar -->
                        <div class="d-flex flex-wrap justify-content-md-end align-items-center gap-2">
                            <button type="button" 
                                    class="btn btn-card-compare btn-add-compare"
                                    data-college-id="{{ $college->id }}"
                                    data-college-slug="{{ $college->slug }}"
                                    data-college-name="{{ $college->short_name ?: $college->name }}"
                                    data-college-logo="{{ $college->logo ? (str_starts_with($college->logo, 'http') ? $college->logo : asset('storage/' . $college->logo)) : '' }}"
                                    onclick="toggleCollegeComparison(this)"
                                    title="Compare this college">
                                <i class="bi bi-arrow-left-right me-1"></i>
                                <span class="compare-btn-text">Compare</span>
                            </button>
                            <a href="{{ route('college.show', $college->slug) }}" class="btn btn-view-details">
                                <i class="bi bi-eye me-1"></i> View Details
                            </a>
                            <a href="tel:{{ $siteSettings['general.support_phone'] ?? '' }}" class="btn btn-free-counselling">
                                <i class="bi bi-telephone-plus me-1"></i> Free Counseling
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5 bg-white rounded-4 border">
                <i class="bi bi-search fs-1 text-muted d-block mb-2"></i>
                <h5 class="fw-bold text-dark">No colleges match your filters</h5>
                <p class="text-muted small">Try broadening your stream, course, or location selections.</p>
                <a href="{{ url()->current() }}" class="btn btn-outline-primary btn-sm">Reset All Filters</a>
            </div>
            @endforelse

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $colleges->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>

<!-- Mobile Filter Drawer -->
<button type="button"
    class="mobile-bottom-filter"
    id="mobileFilterToggle"
    aria-expanded="false"
    aria-controls="mobileFilterPanel">
    <i class="bi bi-sliders2-vertical"></i>
    <span>Filters</span>
    @if($activeCount ?? 0)
    <b class="mobile-filter-count">{{ $activeCount }}</b>
    @endif
</button>

<div class="mobile-filter-overlay" id="mobileFilterOverlay"></div>

@push('scripts')
    @vite(['resources/js/pages/college-index.js'])
@endpush

@endsection
