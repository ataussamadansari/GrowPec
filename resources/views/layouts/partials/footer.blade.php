<!-- Scenic Horizon Footer -->
<footer class="gp-footer">
    @php
        $footerAddresses = !empty($contactAddresses) ? $contactAddresses : (!empty($siteSettings['general.office_address']) ? [['title' => 'Head Office', 'address' => $siteSettings['general.office_address'], 'map_url' => $siteSettings['general.map_embed_url'] ?? '']] : []);
        $footerPhones = !empty($contactPhones) ? $contactPhones : (!empty($siteSettings['general.support_phone']) ? [['title' => 'Helpline', 'number' => $siteSettings['general.support_phone']]] : []);
        $footerEmails = !empty($contactEmails) ? $contactEmails : (!empty($siteSettings['general.support_email']) ? [['title' => 'Support Email', 'email' => $siteSettings['general.support_email']]] : []);
    @endphp

    <div class="container gp-footer-main">
        <div class="row gy-5 justify-content-between">

            <!-- Left Brand Block -->
            <div class="col-lg-4 col-md-12">
                <a href="{{ route('home') }}" class="gp-footer-brand">
                    <img src="{{ asset('assets/growpec.webp') }}" alt="GrowPEC Logo" class="gp-footer-logo">
                </a>

                <p class="gp-footer-description">
                    Built for students who believe verified admission guidance should be the default.
                </p>

                <div class="gp-social-links">
                    @if(!empty($siteSettings['social.twitter']))
                        <a href="{{ $siteSettings['social.twitter'] }}" aria-label="X / Twitter" target="_blank"
                            rel="noopener noreferrer">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                    @endif
                    @if(!empty($siteSettings['social.instagram']))
                        <a href="{{ $siteSettings['social.instagram'] }}" aria-label="Instagram" target="_blank"
                            rel="noopener noreferrer">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif
                    @if(!empty($siteSettings['social.linkedin']))
                        <a href="{{ $siteSettings['social.linkedin'] }}" aria-label="LinkedIn" target="_blank"
                            rel="noopener noreferrer">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    @endif
                    @if(!empty($siteSettings['social.youtube']))
                        <a href="{{ $siteSettings['social.youtube'] }}" aria-label="YouTube" target="_blank"
                            rel="noopener noreferrer">
                            <i class="bi bi-youtube"></i>
                        </a>
                    @endif
                    @if(!empty($siteSettings['social.facebook']))
                        <a href="{{ $siteSettings['social.facebook'] }}" aria-label="Facebook" target="_blank"
                            rel="noopener noreferrer">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Right 4 Airy Columns -->
            <div class="col-lg-8 col-md-12">
                <div class="row gy-4">

                    <!-- Col 1: Explore -->
                    <div class="col-6 col-sm-3">
                        <h6 class="gp-footer-heading">Explore</h6>
                        <ul class="gp-footer-links">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('colleges.regular') }}">Regular Colleges</a></li>
                            @if((string) ($siteSettings['features.enable_online_colleges'] ?? '1') === '1')
                                <li><a href="{{ route('colleges.online') }}">Online Colleges</a></li>
                            @endif
                            <li><a href="{{ route('colleges.compare') }}">Compare Colleges</a></li>
                            <li>
                                @if(request()->routeIs('home'))
                                    <button type="button" data-bs-toggle="modal" data-bs-target="#websiteReviewModal">
                                        Rate &amp; Review
                                    </button>
                                @else
                                    <a href="{{ route('website.reviews.write') }}">Rate &amp; Review</a>
                                @endif
                            </li>
                        </ul>
                    </div>

                    <!-- Col 2: Programs -->
                    <div class="col-6 col-sm-3">
                        <h6 class="gp-footer-heading">Programs</h6>
                        <ul class="gp-footer-links">
                            <li><a href="{{ route('colleges.regular') }}?courses[]=mba">MBA / PGDM</a></li>
                            <li><a href="{{ route('colleges.regular') }}?courses[]=btech">B.Tech</a></li>
                            <li><a href="{{ route('colleges.regular') }}?courses[]=bca">BCA / MCA</a></li>
                            <li><a href="{{ route('colleges.regular') }}?courses[]=bpharma">B.Pharm / D.Pharm</a>
                            </li>
                            <li><a href="{{ route('colleges.regular') }}">All Courses</a></li>
                        </ul>
                    </div>

                    <!-- Col 3: Company -->
                    <div class="col-6 col-sm-3">
                        <h6 class="gp-footer-heading">Company</h6>
                        <ul class="gp-footer-links">
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                            <li>
                                <button type="button" data-bs-toggle="modal" data-bs-target="#counselingModal">
                                    Enquiry Now
                                </button>
                            </li>
                            @if(isset($centerLogins) && $centerLogins->isNotEmpty())
                                <li class="dropdown">
                                    <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        Center Login
                                    </a>
                                    <ul class="dropdown-menu shadow-sm border-0" style="font-size: 0.8rem;">
                                        @foreach($centerLogins as $cLogin)
                                            <li>
                                                <a class="dropdown-item py-1.5 px-3 d-flex align-items-center justify-content-between gap-2"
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
                    </div>

                    <!-- Col 4: Primary Contact Only -->
                    @php
                        $mainPhone = $footerPhones[0] ?? null;
                        $mainEmail = $footerEmails[0] ?? null;
                        $mainAddress = $footerAddresses[0] ?? null;
                    @endphp
                    <div class="col-6 col-sm-3">
                        <h6 class="gp-footer-heading">Contact</h6>

                        @if($mainPhone)
                            <div class="gp-footer-contact-item">
                                @if(!empty($mainPhone['title']))
                                    <span class="gp-footer-contact-label">{{ $mainPhone['title'] }}</span>
                                @endif
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $mainPhone['number']) }}"
                                    class="gp-footer-contact-val">
                                    {{ $mainPhone['number'] }}
                                </a>
                            </div>
                        @endif

                        @if($mainEmail)
                            <div class="gp-footer-contact-item">
                                @if(!empty($mainEmail['title']))
                                    <span class="gp-footer-contact-label">{{ $mainEmail['title'] }}</span>
                                @endif
                                <a href="mailto:{{ $mainEmail['email'] }}" class="gp-footer-contact-val">
                                    {{ $mainEmail['email'] }}
                                </a>
                            </div>
                        @endif

                        @if($mainAddress)
                            @php
                                $dirMapHref = !empty($mainAddress['map_url'])
                                    ? (str_contains($mainAddress['map_url'], 'maps/embed') || str_contains($mainAddress['map_url'], 'output=embed')
                                        ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mainAddress['address'])
                                        : $mainAddress['map_url'])
                                    : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mainAddress['address']);
                            @endphp
                            <div class="gp-footer-contact-item">
                                <span class="gp-footer-contact-label">
                                    <span>{{ $mainAddress['title'] ?: 'Head Office' }}</span>
                                    <a href="{{ $dirMapHref }}" target="_blank" rel="noopener noreferrer"
                                        class="gp-footer-map-pill">Map ↗</a>
                                </span>
                                <span class="gp-footer-contact-val">{{ $mainAddress['address'] }}</span>
                            </div>
                        @endif
                    </div>

                </div>
            </div>

        </div>

        <!-- Centered Copyright -->
        <div class="gp-footer-center-copy">
            © {{ date('Y') }} GrowPEC.
        </div>
    </div>

    <!-- Scenic Sky + Oversized White Wordmark + Rolling Green Hills -->
    <div class="gp-footer-horizon" aria-hidden="true">
        <div class="gp-footer-giant-word">growpec</div>
        <img src="{{ asset('assets/footer-hills-fg.webp') }}" alt="" class="gp-footer-hills-fg" decoding="sync"
            fetchpriority="low">
    </div>
</footer>
