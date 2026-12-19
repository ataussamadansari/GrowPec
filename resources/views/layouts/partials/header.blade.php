@php
    $centerLogins = $activeCenterLogins ?? $centerLogins ?? collect();
@endphp
<!-- GrowPEC Responsive Header -->
<header class="gp-header">

    <div class="gp-topbar">
        <div class="container">
            <div class="gp-topbar-inner">
                <span class="gp-topbar-guidance">
                    <i class="bi bi-stars"></i>
                    {{ !empty($siteSettings['general.tagline']) ? $siteSettings['general.tagline'] : 'Need Admission Guidance?' }}
                </span>

                @php
                    $topPhones = !empty($contactPhones) ? $contactPhones : (!empty($siteSettings['general.support_phone']) ? [['title' => 'Helpline', 'number' => $siteSettings['general.support_phone']]] : []);
                @endphp
                @if(!empty($topPhones))
                    @if(count($topPhones) === 1)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $topPhones[0]['number']) }}" class="gp-topbar-phone">
                            <i class="bi bi-telephone-fill"></i>
                            {{ $topPhones[0]['number'] }}
                        </a>
                    @else
                        <div class="dropdown d-inline-block">
                            <a href="#" class="gp-topbar-phone dropdown-toggle text-decoration-none"
                                id="topbarPhoneDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-telephone-fill"></i>
                                {{ $topPhones[0]['number'] }}
                                <span class="badge bg-dark bg-opacity-25 rounded-pill ms-1"
                                    style="font-size:0.62rem; font-weight:700;">+{{ count($topPhones) - 1 }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2"
                                aria-labelledby="topbarPhoneDropdown"
                                style="font-size: 0.8rem; min-width: 220px; z-index: 1060; border-radius: 10px;">
                                <li class="dropdown-header text-uppercase fw-bold text-muted py-1"
                                    style="font-size: 0.68rem; letter-spacing: 0.5px;">Support Helplines</li>
                                @foreach($topPhones as $phone)
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center justify-content-between gap-3 py-1.5 px-3"
                                            href="tel:{{ preg_replace('/[^0-9+]/', '', $phone['number']) }}">
                                            <span class="text-secondary small">{{ $phone['title'] }}:</span>
                                            <strong class="text-dark">{{ $phone['number'] }}</strong>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif

                <span class="gp-topbar-divider">|</span>

                <span class="gp-topbar-verified">
                    <i class="bi bi-patch-check-fill"></i>
                    100% Verified Information
                </span>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg gp-navbar">
        <div class="container-fluid gp-header-container">

            <a class="navbar-brand gp-brand" href="{{ route('home') }}">
                <img src="{{ asset('assets/logo.svg') }}" alt="GrowPEC Logo" class="gp-header-logo">
            </a>

            <button class="navbar-toggler gp-navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">

                <ul class="navbar-nav gp-nav mx-auto">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">
                            <span>Home</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                            href="{{ route('about') }}">
                            <span>About Us</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('colleges.regular') ? 'active' : '' }}"
                            href="{{ route('colleges.regular') }}">
                            <span>Regular Universities</span>
                        </a>
                    </li>

                    @if((string) ($siteSettings['features.enable_online_colleges'] ?? '1') === '1')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('colleges.online') ? 'active' : '' }}"
                                href="{{ route('colleges.online') }}">
                                <span>Online/Distance Universities</span>
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                            href="{{ route('contact') }}">
                            <span>Contact Us</span>
                        </a>
                    </li>

                    @if(isset($centerLogins) && $centerLogins->isNotEmpty())
                        <li class="nav-item dropdown gp-nav-dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="centerLoginDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <span>Center Login</span>
                            </a>
                            <ul class="dropdown-menu gp-nav-dropdown-menu shadow-sm"
                                aria-labelledby="centerLoginDropdown">
                                @foreach($centerLogins as $cLogin)
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center justify-content-between gap-3 py-2 px-3"
                                            href="{{ $cLogin->url }}" target="_blank" rel="noopener noreferrer">
                                            <span>{{ $cLogin->title }}</span>
                                            <i class="bi bi-box-arrow-up-right small text-muted"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endif

                </ul>

                <div class="gp-header-action d-flex align-items-center">
                    <button type="button" class="gp-call-btn border-0 text-start" data-bs-toggle="modal"
                        data-bs-target="#counselingModal">
                        <span class="gp-call-icon">
                            <i class="bi bi-chat-square-text-fill"></i>
                        </span>

                        <span class="gp-call-content">
                            <small>Admission Help</small>
                            <strong>Enquiry Now</strong>
                        </span>

                        <i class="bi bi-arrow-up-right gp-call-arrow"></i>
                    </button>
                </div>

            </div>
        </div>
    </nav>
</header>
