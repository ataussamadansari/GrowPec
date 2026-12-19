
@php
    $enableCompareDock = (string) ($siteSettings['features.enable_comparison_dock'] ?? '1') === '1';
    $enableFloatingWhatsapp = (string) ($siteSettings['features.enable_floating_whatsapp'] ?? '1') === '1';
    $whatsappNumber = preg_replace('/\D/', '', $siteSettings['general.whatsapp_number'] ?? '');
@endphp

@if($enableFloatingWhatsapp && !empty($whatsappNumber))
    <!-- Floating WhatsApp Quick Guidance CTA -->
    <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello GrowPec, I need admission guidance.') }}"
        class="gp-floating-whatsapp shadow-lg" target="_blank" rel="noopener noreferrer"
        aria-label="Chat with Admission Counselor on WhatsApp" title="Chat on WhatsApp">
        <i class="bi bi-whatsapp"></i>
        <span class="gp-floating-whatsapp-tooltip">Chat with Counselor</span>
    </a>
@endif

@if($enableCompareDock && !request()->routeIs('colleges.compare'))
    <!-- =========================================================
         GrowPEC Floating Comparison Dock
         ========================================================= -->
    <div id="gpCompareDock" class="gp-compare-dock" data-compare-url="{{ route('colleges.compare') }}" aria-live="polite">
        <div class="container-xl">
            <div class="gp-compare-dock-card">
                <div class="gp-compare-dock-header d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="gp-compare-dock-badge">
                            <i class="bi bi-arrow-left-right"></i>
                        </span>
                        <span class="gp-compare-dock-title fw-bold">Compare Colleges</span>
                        <span id="gpCompareCountBadge" class="badge rounded-pill bg-light text-primary border">0 /
                            4</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button"
                            class="btn btn-link btn-sm text-secondary text-decoration-none p-0 gp-compare-clear-btn"
                            onclick="clearAllCompareColleges()">
                            <i class="bi bi-trash3 me-1"></i>Clear All
                        </button>
                        <button type="button" class="btn-close gp-compare-close-btn"
                            aria-label="Minimize comparison dock" onclick="minimizeCompareDock()"></button>
                    </div>
                </div>

                <div class="row align-items-center g-2 g-md-3">
                    <!-- 4 College Slots -->
                    <div class="col-12 col-md-8 col-lg-9">
                        <div class="gp-compare-slots-wrapper d-flex gap-2" id="gpCompareSlots">
                            <!-- Populated by JS -->
                        </div>
                    </div>

                    <!-- Compare CTA -->
                    <div class="col-12 col-md-4 col-lg-3 text-end">
                        <button type="button" id="gpCompareSubmitBtn"
                            class="btn btn-warning w-100 fw-bold shadow-sm gp-compare-cta" onclick="launchComparison()">
                            <i class="bi bi-lightning-charge-fill me-1"></i>Compare Now (<span
                                id="gpCompareSubmitCount">0</span>)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

