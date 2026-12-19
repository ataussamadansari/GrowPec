@extends('layouts.app')

@section('title', 'Contact Us - GrowPec | Get Admission Guidance')

@push('styles')
    @vite(['resources/css/pages/contact.css'])
@endpush

@section('content')

@php
    $makeDirectionsUrl = function($rawUrl, $address = '', $title = '') {
        $clean = trim($rawUrl ?? '');
        if (preg_match('/src=["\']([^"\']+)["\']/i', $clean, $mSrc)) {
            $clean = $mSrc[1];
        }

        // If it's a standard web link to Google Maps (not an embed iframe URL), open it directly
        if (!empty($clean) && !str_contains($clean, 'maps/embed') && !str_contains($clean, 'output=embed')) {
            return $clean;
        }

        // If it's an embed URL, Google blocks opening /maps/embed directly in a new tab.
        // Convert it to a valid Google Maps Directions URL:
        if (!empty($clean)) {
            // 1. Extract place name from !2s... in pb parameter (e.g. !2sSamad%20Power%20Loom)
            if (preg_match('/!2s([^!&]+)/i', $clean, $mPlace)) {
                $place = urldecode($mPlace[1]);
                if (!empty($place)) {
                    return 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode($place);
                }
            }

            // 2. Extract latitude & longitude from !3d... and !2d...
            $lat = null;
            $lng = null;
            if (preg_match('/!3d([-0-9.]+)/i', $clean, $mLat)) {
                $lat = $mLat[1];
            }
            if (preg_match('/!2d([-0-9.]+)/i', $clean, $mLng)) {
                $lng = $mLng[1];
            }
            if ($lat && $lng) {
                return 'https://www.google.com/maps/dir/?api=1&destination=' . $lat . ',' . $lng;
            }

            // 3. Extract query ?q= if available
            if (preg_match('/[?&]q=([^&]+)/i', $clean, $mQ)) {
                $q = urldecode($mQ[1]);
                if (!empty($q)) {
                    return 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode($q);
                }
            }
        }

        // Fallback: destination by address or title
        $destination = !empty($address) ? $address : $title;
        return 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode($destination ?: 'GrowPec');
    };
@endphp

{{-- =========================================================
     1. CONTACT HERO
     ========================================================= --}}
<section class="contact-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-7 col-lg-7">
                <div class="contact-hero-content">
                    <span class="contact-eyebrow">
                        <i class="bi bi-chat-dots-fill"></i>
                        Contact GrowPec
                    </span>

                    <h1>
                        Let's Make Your
                        <span>Education Journey Clearer.</span>
                    </h1>

                    <p class="contact-hero-text">
                        Have a question about colleges, courses, fees, admissions or
                        online education? Share your details and our team can help you
                        understand your options and next steps.
                    </p>

                    <div class="contact-quick-points">
                        <span class="contact-quick-point">
                            <i class="bi bi-check-circle-fill"></i>
                            Student-focused guidance
                        </span>
                        <span class="contact-quick-point">
                            <i class="bi bi-check-circle-fill"></i>
                            Admission support
                        </span>
                        <span class="contact-quick-point">
                            <i class="bi bi-check-circle-fill"></i>
                            Regular & online options
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-5 col-lg-5">
                <div class="contact-hero-card">
                    <div class="contact-hero-card-icon">
                        <i class="bi bi-headset"></i>
                    </div>

                    <h3>Need Help Choosing?</h3>

                    <p>
                        Tell us what you are looking for. We can help you explore
                        suitable colleges, programs and admission-related information.
                    </p>

                    <span class="contact-hero-card-badge">
                        <i class="bi bi-shield-check"></i>
                        Simple • Student-first • Helpful
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     2. CONTACT FORM + INFORMATION
     ========================================================= --}}
<section class="contact-section">
    <div class="container">
        <div class="row g-4 align-items-stretch">

            <div class="col-lg-5">
                <div class="contact-info-card">
                    <span class="contact-card-label">Connect With Us</span>

                    <h2>We're Here to Help</h2>

                    <p class="contact-card-text">
                        Whether you are comparing colleges, looking for a course,
                        checking admission information or simply need direction,
                        send us your query and our team will guide you.
                    </p>

                    <div class="contact-info-list">

                        <!-- Multi-Phone -->
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <h6>Call Our Team</h6>
                                @if(isset($contactPhones) && count($contactPhones) > 0)
                                    <div class="d-flex flex-column gap-2 mt-1">
                                        @foreach($contactPhones as $phoneItem)
                                            <div class="contact-chip-row">
                                                @if(!empty($phoneItem['title']))
                                                    <span class="contact-chip-badge">{{ $phoneItem['title'] }}</span>
                                                @endif
                                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phoneItem['number']) }}" class="contact-chip-link">
                                                    {{ $phoneItem['number'] }}
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="mt-1">
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['general.support_phone'] ?? '') }}" class="contact-chip-link">
                                            {{ $siteSettings['general.support_phone'] ?? 'Contact us for support' }}
                                        </a>
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Multi-Email -->
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <h6>Email Support</h6>
                                @if(isset($contactEmails) && count($contactEmails) > 0)
                                    <div class="d-flex flex-column gap-2 mt-1">
                                        @foreach($contactEmails as $emailItem)
                                            <div class="contact-chip-row">
                                                @if(!empty($emailItem['title']) && (count($contactEmails) > 1 || $emailItem['title'] !== 'Support Email'))
                                                    <span class="contact-chip-badge email-badge">{{ $emailItem['title'] }}</span>
                                                @endif
                                                <a href="mailto:{{ $emailItem['email'] }}" class="contact-chip-link text-break">
                                                    {{ $emailItem['email'] }}
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="mt-1">
                                        <a href="mailto:{{ $siteSettings['general.support_email'] ?? 'info@growpec.com' }}" class="contact-chip-link text-break">
                                            {{ $siteSettings['general.support_email'] ?? 'info@growpec.com' }}
                                        </a>
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Multi-Address -->
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <h6>{{ (isset($contactAddresses) && count($contactAddresses) > 1) ? 'Office Locations' : 'Office Location' }}</h6>
                                @if(isset($contactAddresses) && count($contactAddresses) > 0)
                                    <div class="d-flex flex-column gap-2 mt-2">
                                        @foreach($contactAddresses as $addrItem)
                                            <div class="contact-loc-box">
                                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                                    <span class="contact-loc-tag">{{ $addrItem['title'] ?? 'Office' }}</span>
                                                    @php
                                                        $locMapLink = $makeDirectionsUrl($addrItem['map_url'] ?? '', $addrItem['address'] ?? '', $addrItem['title'] ?? '');
                                                    @endphp
                                                    <a href="{{ $locMapLink }}" target="_blank" rel="noopener noreferrer" class="contact-loc-link">
                                                        <span>Map</span> <i class="bi bi-arrow-up-right"></i>
                                                    </a>
                                                </div>
                                                <p class="contact-loc-text mb-0">{{ $addrItem['address'] }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="mt-1 text-muted small">
                                        {{ $siteSettings['general.office_address'] ?? 'Varanasi, Uttar Pradesh, India' }}
                                    </p>
                                @endif
                            </div>
                        </div>

                    </div>

                    <div class="contact-trust-strip">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Your information is used only to respond to your enquiry.</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-form-card">
                    <div class="contact-form-head">
                        <div>
                            <span class="contact-card-label">Send an Enquiry</span>
                            <h2>Tell Us What You Need</h2>
                        </div>

                        <span class="contact-form-head-badge">
                            <i class="bi bi-lightning-charge-fill"></i>
                            Quick Enquiry
                        </span>
                    </div>

                    <form id="contactPageLeadForm"
                          action="{{ route('lead.submit') }}"
                          method="POST">
                        @csrf

                        <input type="hidden" name="source" value="contact_page">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="contact-form-group mb-0">
                                    <label class="contact-form-label">
                                        Your Name <span>*</span>
                                    </label>
                                    <input type="text"
                                           name="name"
                                           class="contact-input"
                                           placeholder="Enter your name"
                                           autocomplete="name"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="contact-form-group mb-0">
                                    <label class="contact-form-label">
                                        Phone Number <span>*</span>
                                    </label>
                                    <input type="tel"
                                           name="phone"
                                           class="contact-input"
                                           placeholder="Enter mobile number"
                                           inputmode="tel"
                                           autocomplete="tel"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="contact-form-group mb-0">
                                    <label class="contact-form-label">
                                        Email Address
                                    </label>
                                    <input type="email"
                                           name="email"
                                           class="contact-input"
                                           placeholder="you@example.com"
                                           autocomplete="email">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="contact-form-group mb-0">
                                    <label class="contact-form-label">
                                        Your City
                                    </label>
                                    <input type="text"
                                           name="city"
                                           class="contact-input"
                                           placeholder="Enter your city"
                                           autocomplete="address-level2">
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="contact-form-group mb-0">
                                    <label class="contact-form-label">
                                        What can we help you with?
                                    </label>
                                    <select name="interest" class="contact-select">
                                        <option value="">Select an option</option>
                                        <option value="College Selection">College Selection</option>
                                        <option value="Course Selection">Course Selection</option>
                                        <option value="Admission Guidance">Admission Guidance</option>
                                        <option value="Fees & Scholarships">Fees & Scholarships</option>
                                        <option value="Online Education">Online Education</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="contact-form-group mb-0">
                                    <label class="contact-form-label">
                                        Your Message
                                    </label>
                                    <textarea name="message"
                                              class="contact-textarea"
                                              placeholder="Tell us briefly what you are looking for..."></textarea>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="contact-submit" id="contactPageSubmitBtn">
                                    <i class="bi bi-send-fill"></i>
                                    Send Enquiry
                                    <i class="bi bi-arrow-right"></i>
                                </button>

                                <p class="contact-form-note">
                                    By submitting this form, you agree to be contacted
                                    regarding your enquiry.
                                </p>
                            </div>
                        </div>
                    <div id="contactPageLeadMessage" class="contact-lead-message" role="alert" aria-live="polite" style="display:none;"></div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Office locations and map are controlled from Admin → Settings. --}}
@php
    $rawLocations = $contactAddresses ?? [];
    if (empty($rawLocations)) {
        $rawLocations = [[
            'title' => 'Head Office',
            'address' => $siteSettings['general.office_address'] ?? 'Varanasi, Uttar Pradesh, India',
            'map_url' => $siteSettings['general.map_embed_url'] ?? '',
        ]];
    }

    $extractCleanUrl = function($str) {
        $trimmed = trim($str ?? '');
        if (preg_match('/src=["\']([^"\']+)["\']/i', $trimmed, $m)) {
            return $m[1];
        }
        return $trimmed;
    };

    $processedLocations = [];
    foreach ($rawLocations as $loc) {
        $addr = trim($loc['address'] ?? '');
        $rawMap = trim($loc['map_url'] ?? '');
        $cleanMap = $extractCleanUrl($rawMap);

        // Directions URL: Convert Embed URL into a valid Google Maps Directions URL (or direct map link)
        $directionsUrl = $makeDirectionsUrl($cleanMap, $addr, $loc['title'] ?? '');

        // Frame URL for iframe
        $frameUrl = (!empty($cleanMap) && (str_contains($cleanMap, 'embed') || str_contains($cleanMap, 'output=embed')))
            ? $cleanMap
            : 'https://maps.google.com/maps?q=' . urlencode($addr) . '&output=embed';

        $processedLocations[] = [
            'title' => $loc['title'] ?? 'Office Location',
            'address' => $addr,
            'map_url' => $cleanMap,
            'directions_url' => $directionsUrl,
            'frame_url' => $frameUrl,
        ];
    }

    $firstLoc = $processedLocations[0];
@endphp

<section class="contact-map-section" aria-labelledby="contactMapTitle">
    <div class="container">
        <div class="contact-map-card">
            <div class="contact-map-copy">
                <span class="contact-card-label">Visit GrowPec</span>

                @if(count($processedLocations) > 1)
                    <div class="contact-branch-tabs my-3">
                        @foreach($processedLocations as $idx => $ploc)
                            <button type="button"
                                    class="branch-tab-btn {{ $idx === 0 ? 'active' : '' }}"
                                    data-title="{{ $ploc['title'] }}"
                                    data-address="{{ $ploc['address'] }}"
                                    data-directions="{{ $ploc['directions_url'] }}"
                                    data-frame="{{ $ploc['frame_url'] }}">
                                <i class="bi bi-geo-alt-fill me-1"></i>{{ $ploc['title'] }}
                            </button>
                        @endforeach
                    </div>
                @endif

                <h2 id="contactMapTitle">{{ $firstLoc['title'] }}</h2>
                <div class="contact-map-address">
                    <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                    <span id="contactMapAddressText">{{ $firstLoc['address'] }}</span>
                </div>
                <a class="contact-map-link" id="contactMapDirectionsBtn" href="{{ $firstLoc['directions_url'] }}" target="_blank" rel="noopener noreferrer">
                    Get directions <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            </div>
            <div class="contact-map-frame">
                <iframe
                    id="contactMapIframe"
                    src="{{ $firstLoc['frame_url'] }}"
                    title="Map showing GrowPec office location"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     3. WHAT CAN WE HELP WITH
     ========================================================= --}}
<section class="contact-help-section">
    <div class="container">
        <div class="contact-heading">
            <div class="label">How We Can Help</div>
            <h2>Not Sure What to Ask? Start Here.</h2>
            <p>
                You can reach out to GrowPec for guidance around different parts
                of your college and education decision-making journey.
            </p>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="contact-help-card">
                    <div class="contact-help-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h4>College Selection</h4>
                    <p>
                        Need help narrowing down colleges based on your preferred
                        location, program or education mode? Tell us your requirements.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-help-card">
                    <div class="contact-help-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <h4>Course & Career Direction</h4>
                    <p>
                        Exploring different degrees or specializations? Share what
                        you are considering and ask about available options.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-help-card">
                    <div class="contact-help-icon">
                        <i class="bi bi-file-earmark-check-fill"></i>
                    </div>
                    <h4>Admission Information</h4>
                    <p>
                        Ask about admission-related information, fees, scholarships
                        or the next steps you should verify with an institution.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     4. FAQ
     ========================================================= --}}
<section class="contact-faq">
    <div class="container">
        <div class="contact-heading">
            <div class="label">Frequently Asked</div>
            <h2>Common Questions</h2>
            <p>
                A few quick answers before you send your enquiry.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="accordion" id="contactFaq">

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqOne">
                                Can GrowPec help me choose a college?
                            </button>
                        </h2>
                        <div id="faqOne"
                             class="accordion-collapse collapse show"
                             data-bs-parent="#contactFaq">
                            <div class="accordion-body">
                                Yes. You can share your preferred course, city,
                                education mode and other requirements so the team
                                can help you understand suitable options.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqTwo">
                                Can I ask about fees and scholarships?
                            </button>
                        </h2>
                        <div id="faqTwo"
                             class="accordion-collapse collapse"
                             data-bs-parent="#contactFaq">
                            <div class="accordion-body">
                                You can ask about available fee and scholarship
                                information. Before making an admission or payment
                                decision, always verify the latest details directly
                                with the respective institution.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqThree">
                                Does GrowPec cover online education?
                            </button>
                        </h2>
                        <div id="faqThree"
                             class="accordion-collapse collapse"
                             data-bs-parent="#contactFaq">
                            <div class="accordion-body">
                                GrowPec supports discovery of both regular and online
                                education options, helping students explore programs
                                and colleges according to their needs.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqFour">
                                What details should I include in my enquiry?
                            </button>
                        </h2>
                        <div id="faqFour"
                             class="accordion-collapse collapse"
                             data-bs-parent="#contactFaq">
                            <div class="accordion-body">
                                Your name, phone number, city, preferred course or
                                college and a short description of what you need
                                help with are enough to get started.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     5. FINAL CTA
     ========================================================= --}}
<section class="pb-5">
    <div class="container">
        <div class="contact-cta">
            <h2>Still Have a Question?</h2>
            <p>
                Don't worry if you are not sure where to begin. Send us your
                requirements and take the first step toward a more informed choice.
            </p>

            <button type="button"
                    class="btn"
                    data-bs-toggle="modal"
                    data-bs-target="#counselingModal">
                <i class="bi bi-headset me-1"></i>
                Get Free Counselling
            </button>
        </div>
    </div>
</section>


@push('scripts')
    @vite(['resources/js/pages/contact.js'])
@endpush

@endsection
