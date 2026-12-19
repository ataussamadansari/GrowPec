{{-- =========================================================
     Top Regular Universities
     ========================================================= --}}
<section class="py-5 college-grid-section">
    <div class="container">
        <div class="cities-heading mb-4">
            <span class="badge bg-primary-subtle text-primary fw-bold mb-2">
                Campus Programs
            </span>

            <h3 class="section-title mb-2">Top Regular Universities</h3>

            <div class="cities-heading-line mt-2"></div>

            <span class="top-college-scroll-hint mt-2">
                <i class="bi bi-arrow-left-right"></i> Swipe to explore
            </span>
        </div>

        {{-- Show only 10 colleges on homepage; horizontal scroll on all devices --}}
        <div class="top-colleges-scroll">
            @forelse($regularColleges as $college)
            <div class="top-college-item">
                <a href="{{ route('college.show', $college->slug) }}" class="college-card">
                    <div class="college-image-wrapper">
                        <img src="{{ $college->banner_url }}" class="college-card-img" alt="{{ $college->name }}" loading="lazy">
                        @if($college->college_type)
                        <span class="college-type-pill">{{ $college->college_type }}</span>
                        @endif
                        <div class="college-logo-wrapper">
                            <img src="{{ $college->logo_url ?? $college->banner_url }}" class="college-logo" alt="{{ $college->name }} logo" loading="lazy">
                        </div>
                    </div>

                    <div class="college-card-body">
                        <h5 class="college-name">{{ $college->name }}</h5>
                        <div class="college-info">
                            <div class="college-info-row">
                                <span class="college-info-icon"><i class="bi bi-bank2"></i></span>
                                <span class="college-info-text">{{ $college->college_type }} {{ $college->institution_category ?? 'University' }}</span>
                            </div>
                            <div class="college-info-row">
                                <span class="college-info-icon"><i class="bi bi-geo-alt-fill text-danger"></i></span>
                                <span class="college-info-text">{{ $college->state }}, {{ $college->city }}</span>
                            </div>
                            <div class="college-info-row">
                                <span class="college-info-icon"><i class="bi bi-gear-fill"></i></span>
                                <span class="college-info-text">
                                    @if($college->established_year)
                                    Estd year {{ $college->established_year }}
                                    @else
                                    Established info unavailable
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted mb-0">Colleges are being updated. Check back soon!</p>
            </div>
            @endforelse
        </div>

        <div class="college-view-all-wrap">
            <a href="{{ route('colleges.regular') }}" class="btn btn-outline-primary btn-sm section-link">
                View All <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    </div>
</section>

{{-- =========================================================
     4. TOP ONLINE & DISTANCE UNIVERSITIES
     ========================================================= --}}
@if((string) ($siteSettings['features.enable_online_colleges'] ?? '1') === '1')
<section class="py-5 online-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="badge bg-success-subtle text-success fw-bold mb-1">UGC-DEB Approved</span>
                <h3 class="section-title mb-0">Top Online Universities</h3>
                <div class="cities-heading-line mt-2"></div>
                <span class="top-college-scroll-hint mt-2">
                    <i class="bi bi-arrow-left-right"></i> Swipe to explore
                </span>
            </div>
        </div>

        <div class="top-colleges-scroll">
            @forelse($onlineColleges as $college)
            <div class="top-college-item">
                <a href="{{ route('college.show', $college->slug) }}" class="college-card">
                    <div class="college-image-wrapper">
                        <img src="{{ $college->banner_url }}" class="college-card-img" alt="{{ $college->name }}" loading="lazy">
                        <span class="college-type-pill online">100% Online</span>
                        <div class="college-logo-wrapper">
                            <img src="{{ $college->logo_url ?? $college->banner_url }}" class="college-logo" alt="{{ $college->name }} logo" loading="lazy">
                        </div>
                    </div>

                    <div class="college-card-body">
                        <h5 class="college-name">{{ $college->name }}</h5>
                        <div class="college-info">
                            <div class="college-info-row">
                                <span class="college-info-icon"><i class="bi bi-bank2"></i></span>
                                <span class="college-info-text">{{ $college->college_type }} {{ $college->institution_category ?? 'University' }}</span>
                            </div>
                            <div class="college-info-row">
                                <span class="college-info-icon"><i class="bi bi-geo-alt-fill text-danger"></i></span>
                                <span class="college-info-text">{{ $college->state }}, {{ $college->city }}</span>
                            </div>
                            <div class="college-info-row">
                                <span class="college-info-icon"><i class="bi bi-gear-fill"></i></span>
                                <span class="college-info-text">
                                    @if($college->established_year)
                                    Estd year {{ $college->established_year }}
                                    @else
                                    Established info unavailable
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted mb-0">Online universities data coming soon.</p>
            </div>
            @endforelse
        </div>

        <div class="college-view-all-wrap">
            <a href="{{ route('colleges.online') }}" class="btn btn-outline-primary btn-sm section-link">
                View All <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    </div>
</section>
@endif

{{-- =========================================================
     Top Regular/Distance Colleges
     ========================================================= --}}
<section class="py-5 college-grid-section">
    <div class="container">
        <div class="cities-heading mb-4">
            <span class="badge bg-primary-subtle text-primary fw-bold mb-2">
                Campus & Distance Programs
            </span>

            <h3 class="section-title mb-2">Top Regular & Distance Colleges</h3>

            <div class="cities-heading-line mt-2"></div>

            <span class="top-college-scroll-hint mt-2">
                <i class="bi bi-arrow-left-right"></i> Swipe to explore
            </span>
        </div>

        {{-- Show only 10 colleges on homepage; horizontal scroll on all devices --}}
        <div class="top-colleges-scroll">
            @forelse($roColleges as $college)
            <div class="top-college-item">
                <a href="{{ route('college.show', $college->slug) }}" class="college-card">
                    <div class="college-image-wrapper">
                        <img src="{{ $college->banner_url }}" class="college-card-img" alt="{{ $college->name }}" loading="lazy">
                        @if($college->college_type)
                        <span class="college-type-pill">{{ $college->college_type }}</span>
                        @endif
                        <div class="college-logo-wrapper">
                            <img src="{{ $college->logo_url ?? $college->banner_url }}" class="college-logo" alt="{{ $college->name }} logo" loading="lazy">
                        </div>
                    </div>

                    <div class="college-card-body">
                        <h5 class="college-name">{{ $college->name }}</h5>
                        <div class="college-info">
                            <div class="college-info-row">
                                <span class="college-info-icon"><i class="bi bi-bank2"></i></span>
                                <span class="college-info-text">{{ $college->college_type }} {{ $college->institution_category ?? 'University' }}</span>
                            </div>
                            <div class="college-info-row">
                                <span class="college-info-icon"><i class="bi bi-geo-alt-fill text-danger"></i></span>
                                <span class="college-info-text">{{ $college->state }}, {{ $college->city }}</span>
                            </div>
                            <div class="college-info-row">
                                <span class="college-info-icon"><i class="bi bi-gear-fill"></i></span>
                                <span class="college-info-text">
                                    @if($college->established_year)
                                    Estd year {{ $college->established_year }}
                                    @else
                                    Established info unavailable
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted mb-0">Colleges are being updated. Check back soon!</p>
            </div>
            @endforelse
        </div>

        <div class="college-view-all-wrap">
            <a href="{{ route('colleges.onlineregular') }}" class="btn btn-outline-primary btn-sm section-link">
                View All <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    </div>
</section>
