{{-- =========================================================
     10. GROWPEC PLATFORM REVIEWS & RATINGS — PREMIUM REDESIGN
     ========================================================= --}}
<section class="growpec-reviews-section relative isolate overflow-hidden bg-gradient-to-b from-white via-slate-50 to-white py-14 sm:py-16 lg:py-20" id="growpecReviewsSection" aria-labelledby="growpecReviewsTitle">
    <div aria-hidden="true" class="pointer-events-none absolute -left-28 top-10 h-72 w-72 rounded-full bg-amber-100/40 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -right-24 bottom-0 h-80 w-80 rounded-full bg-blue-100/50 blur-3xl"></div>

    <div class="container relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Session flash message --}}
        @if(session('website_review_success'))
        <div class="alert mb-7 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-4 text-emerald-900 shadow-sm sm:items-center sm:px-5" role="status" aria-live="polite">
            <span class="mt-0.5 grid h-10 w-10 shrink-0 place-items-center rounded-full bg-emerald-100 text-xl text-emerald-700 sm:mt-0">
                <i class="bi bi-check-lg" aria-hidden="true"></i>
            </span>
            <div class="min-w-0 flex-1">
                <strong class="block font-bold">Review submitted successfully</strong>
                <span class="mt-0.5 block text-sm text-emerald-800">{{ session('website_review_success') }}</span>
            </div>
            <button type="button" class="grid h-8 w-8 shrink-0 place-items-center rounded-full text-emerald-800 transition hover:bg-emerald-100" data-bs-dismiss="alert" aria-label="Dismiss message">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>
        @endif

        {{-- Header --}}
        <div class="mb-8 flex flex-col gap-5 sm:mb-10 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-3xl">
                <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3.5 py-2 text-xs font-bold uppercase tracking-[0.12em] text-amber-800 sm:text-sm">
                    <i class="bi bi-patch-check-fill text-amber-500" aria-hidden="true"></i>
                    Authentic student &amp; parent voices
                </span>
                <h2 id="growpecReviewsTitle" class="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl lg:text-[2.7rem]">
                    Real guidance. <span class="text-blue-800">Genuine stories.</span>
                </h2>
                <p class="mt-3 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg">
                    Read experiences shared by learners and parents about college discovery, comparisons, and admission guidance.
                </p>
            </div>
            <div class="shrink-0 flex flex-wrap items-center gap-2.5">
                <button type="button" data-bs-toggle="modal" data-bs-target="#websiteReviewModal" class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-blue-950 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-950/15 transition duration-200 hover:-translate-y-0.5 hover:bg-blue-900 focus:outline-none focus:ring-4 focus:ring-blue-200 sm:w-auto sm:px-6">
                    <i class="bi bi-pencil-square text-base" aria-hidden="true"></i>
                    Write a review
                </button>
            </div>
        </div>

        {{-- Rating overview --}}
        <div class="gp-review-summary-card mb-9 overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-[0_12px_40px_rgba(15,23,42,0.06)] sm:mb-12">
            <div class="grid lg:grid-cols-[0.85fr_1.5fr]">
                <div class="flex flex-col items-center justify-center border-b border-slate-100 bg-slate-50/70 px-5 py-8 text-center sm:px-8 lg:border-b-0 lg:border-r lg:py-10">
                    <span class="text-xs font-bold uppercase tracking-[0.16em] text-slate-500">Overall rating</span>
                    <div class="mt-3 text-6xl font-black leading-none tracking-[-0.06em] text-slate-950 sm:text-7xl">
                        {{ number_format($websiteReviewsStats['average'] ?? 5.0, 1) }}
                    </div>
                    <div class="mt-4 flex items-center gap-1 text-xl text-amber-500" aria-label="Overall rating stars">
                        @php
                            $avg = (float) ($websiteReviewsStats['average'] ?? 5.0);
                            $fullStars = floor($avg);
                            $hasHalf = ($avg - $fullStars) >= 0.3 && ($avg - $fullStars) <= 0.7;
                        @endphp
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $fullStars)
                                <i class="bi bi-star-fill" aria-hidden="true"></i>
                            @elseif($hasHalf && $i == $fullStars + 1)
                                <i class="bi bi-star-half" aria-hidden="true"></i>
                            @else
                                <i class="bi bi-star text-slate-300" aria-hidden="true"></i>
                            @endif
                        @endfor
                    </div>
                    <p class="mt-3 text-sm text-slate-600">
                        Based on <strong class="font-extrabold text-slate-950">{{ $websiteReviewsStats['count'] ?? 0 }}</strong> verified student ratings
                    </p>
                    <span class="mt-4 inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-800">
                        <i class="bi bi-shield-check text-emerald-600" aria-hidden="true"></i>
                        Moderated reviews
                    </span>
                </div>

                <div class="px-5 py-7 sm:px-8 sm:py-9 lg:px-10">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <h3 class="text-base font-extrabold text-slate-900 sm:text-lg">Rating breakdown</h3>
                        <span class="text-xs font-medium text-slate-500">By star level</span>
                    </div>
                    <div class="flex flex-col gap-4">
                        @for($star = 5; $star >= 1; $star--)
                            @php
                                $dist = $websiteReviewsStats['distribution'][$star] ?? ['count' => 0, 'percentage' => 0];
                            @endphp
                            <div class="grid grid-cols-[4.25rem_minmax(0,1fr)_2.75rem] items-center gap-3 sm:grid-cols-[5rem_minmax(0,1fr)_3rem]">
                                <span class="text-xs font-bold text-slate-600 sm:text-sm">{{ $star }} star{{ $star === 1 ? '' : 's' }}</span>
                                <div class="h-2.5 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-label="{{ $star }} star reviews" aria-valuenow="{{ $dist['percentage'] }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="gp-meter-fill h-full rounded-full bg-gradient-to-r from-amber-400 to-yellow-300 transition-[width] duration-700 ease-out" style="width: {{ $dist['percentage'] }}%;"></div>
                                </div>
                                <span class="text-right text-xs font-semibold tabular-nums text-slate-500">{{ $dist['percentage'] }}%</span>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>

        {{-- Review cards --}}
        <div class="mb-5 flex items-end justify-between gap-4">
            <div>
                <h3 class="text-xl font-extrabold tracking-tight text-slate-950 sm:text-2xl">What people are saying</h3>
                <p class="mt-1 text-sm text-slate-500">Experiences from the GrowPec community</p>
            </div>
            @if($websiteReviews->count() > 0)
            <div class="gp-testimonial-controls" aria-label="Review carousel controls">
                <button type="button" class="gp-testimonial-arrow" id="gpReviewsPrev" aria-label="Previous reviews"><i class="bi bi-arrow-left" aria-hidden="true"></i></button>
                <button type="button" class="gp-testimonial-arrow" id="gpReviewsNext" aria-label="Next reviews"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
            </div>
            @endif
        </div>

        @if($websiteReviews->count() > 0)
        <div class="gp-testimonial-track" id="gpTestimonialTrack" role="region" aria-label="GrowPec student reviews" tabindex="0">
            @foreach($websiteReviews as $review)
            <article class="gp-testimonial-card group flex h-full min-w-0 flex-col">
                <header class="gp-testimonial-header gp-testimonial-header-compact">
                    <div class="gp-testimonial-avatar" aria-hidden="true">{{ strtoupper(substr($review->reviewer_name, 0, 1)) }}</div>
                    <div class="gp-testimonial-author-info">
                        <div class="gp-testimonial-author-line">
                            <span class="gp-testimonial-name">{{ $review->reviewer_name }}</span>
                            @if($review->is_featured)
                            <span class="gp-testimonial-featured" title="Featured review"><i class="bi bi-pin-angle-fill" aria-hidden="true"></i></span>
                            @endif
                        </div>
                        <span class="gp-testimonial-role"><i class="bi bi-patch-check-fill" aria-hidden="true"></i> Verified Student</span>
                    </div>
                    <div class="gp-testimonial-header-right">
                        <div class="gp-testimonial-header-rating" aria-label="Rated {{ $review->rating }} out of 5">
                            <span class="gp-testimonial-stars" aria-hidden="true">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <i class="bi bi-star-fill"></i>
                                    @else
                                        <i class="bi bi-star"></i>
                                    @endif
                                @endfor
                            </span>
                            <span class="gp-testimonial-score">{{ number_format($review->rating, 1) }}</span>
                        </div>
                        <time datetime="{{ $review->created_at?->toIso8601String() }}">{{ $review->created_at?->diffForHumans() }}</time>
                    </div>
                </header>
                <div class="gp-testimonial-divider"></div>
                <div class="gp-testimonial-review-copy">
                    @php($reviewText = trim((string) $review->review))
                    @php($reviewNeedsToggle = mb_strlen($reviewText) > 180)
                    <p class="gp-testimonial-text">
                        @if($reviewNeedsToggle)
                            <span class="gp-review-preview">{{ rtrim(mb_substr($reviewText, 0, 180)) }}…</span><span class="gp-review-full" hidden>{{ $reviewText }}</span><button type="button" class="gp-review-read-toggle" aria-expanded="false">Read more</button>
                        @else
                            {{ $reviewText }}
                        @endif
                    </p>
                </div>
            </article>
            @endforeach
        </div>
        @else
        <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-5 py-12 text-center shadow-sm sm:px-8 sm:py-16">
            <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-amber-50 text-3xl text-amber-600 ring-1 ring-amber-100">
                <i class="bi bi-chat-heart-fill" aria-hidden="true"></i>
            </span>
            <h3 class="mt-5 text-xl font-extrabold text-slate-950 sm:text-2xl">Be the first to review GrowPec</h3>
            <p class="mx-auto mt-2 max-w-xl text-sm leading-6 text-slate-600 sm:text-base">
                Have you explored or enrolled in a university through GrowPec? Share your experience to help future learners make confident decisions.
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <button type="button" data-bs-toggle="modal" data-bs-target="#websiteReviewModal" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-950 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-950/15 transition hover:bg-blue-900 focus:outline-none focus:ring-4 focus:ring-blue-200">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Write the first review
                </button>
                <button type="button" onclick="copyGrowPecReviewLink(this)" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-blue-950">
                    <i class="bi bi-link-45deg text-lg text-blue-900" aria-hidden="true"></i> Share direct link
                </button>
            </div>
        </div>
        @endif
    </div>
</section>

{{-- =========================================================
     WEBSITE REVIEW SUBMISSION MODAL — PREMIUM REDESIGN
     ========================================================= --}}
<div class="modal fade" id="websiteReviewModal" tabindex="-1" aria-labelledby="websiteReviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden rounded-4 border-0 shadow">
            <div class="modal-header d-flex align-items-start justify-content-between gap-3 p-4 text-white border-0" style="background: linear-gradient(135deg, #00163F 0%, #001F59 50%, #1e40af 100%) !important;">
                <div>
                    <h3 class="modal-title mb-1 fs-5 fw-bold text-white" id="websiteReviewModalLabel">
                        <i class="bi bi-star-fill text-warning me-2"></i> Rate & Review GrowPec
                    </h3>
                    <p class="mb-0 small text-light opacity-75">
                        Your honest feedback helps students make confident academic decisions.
                    </p>
                </div>
                <div class="d-flex align-items-center flex-shrink-0">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <form action="{{ route('website.reviews.store') }}" method="POST" id="websiteReviewForm" class="p-4">
                @csrf
                {{-- Anti-Spam Honeypot Field --}}
                <input type="text" name="website_hp" id="website_hp" style="display:none !important; position:absolute !important; left:-9999px !important;" tabindex="-1" autocomplete="off">

                @if($errors->hasAny(['reviewer_name', 'email', 'rating', 'review', 'website_hp']))
                    <div class="alert alert-danger py-2 px-3 small mb-3">
                        <strong class="fw-bold">Please correct the following:</strong>
                        <ul class="mt-1 mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Interactive Star Rating Selector --}}
                <div class="text-center mb-4">
                    <label class="form-label d-block fw-bold text-dark mb-2">How would you rate your overall experience? <span class="text-danger">*</span></label>
                    <div class="gp-star-picker" id="starRatingGroup" role="radiogroup" aria-label="Rating Stars">
                        @for($star = 1; $star <= 5; $star++)
                        <span class="gp-star-item active" data-star="{{ $star }}" role="radio" aria-checked="{{ $star == 5 ? 'true' : 'false' }}" tabindex="0" title="{{ $star }} Stars">
                            <i class="bi bi-star-fill"></i>
                        </span>
                        @endfor
                        <input type="hidden" name="rating" id="selectedRatingInput" value="5" required>
                    </div>
                    <div id="starRatingText" class="mt-2 small fw-bold text-warning" style="color: #b45309 !important;">★★★★★ Outstanding (5/5)</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6">
                        <label for="reviewer_name" class="form-label fw-bold text-dark mb-1">Your full name <span class="text-danger">*</span></label>
                        <input type="text" name="reviewer_name" id="reviewer_name" class="form-control gp-form-input" placeholder="e.g. Rahul Sharma" minlength="2" maxlength="100" autocomplete="name" required>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="email" class="form-label fw-bold text-dark mb-1">Your email address <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control gp-form-input" placeholder="e.g. rahul@example.com" maxlength="150" autocomplete="email" required>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-2 small text-muted mb-3">
                    <i class="bi bi-shield-lock-fill text-success" aria-hidden="true"></i>
                    <span><strong class="text-dark">Privacy promise:</strong> your email address is kept confidential and is never published.</span>
                </div>

                <!--<div>-->
                <!--    <label for="review_title" class="mb-1.5 block text-sm font-bold text-slate-800">Review headline <span class="font-medium text-slate-400">(optional)</span></label>-->
                <!--    <input type="text" name="title" id="review_title" class="gp-form-input" placeholder="e.g. Helpful counseling and clear information" maxlength="150">-->
                <!--</div>-->

                <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <label for="review_body" class="form-label fw-bold text-dark mb-0">Detailed feedback <span class="text-danger">*</span></label>
                        <span class="small text-muted flex-shrink-0" id="reviewCharCounter">0 / 1500 chars (min 15)</span>
                    </div>
                    <textarea name="review" id="review_body" rows="4" class="form-control gp-form-input" placeholder="Tell us about your college search, course information, or admission guidance experience..." minlength="15" maxlength="1500" required></textarea>
                </div>

                <div class="alert alert-info d-flex align-items-start gap-2 py-2 px-3 small mb-4">
                    <i class="bi bi-info-circle-fill flex-shrink-0 mt-1" aria-hidden="true"></i>
                    <span>Every review is moderated by our team before it appears publicly.</span>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold d-flex align-items-center justify-content-center gap-2 rounded-3 shadow-sm" style="background: linear-gradient(135deg, #001F59 0%, #1e40af 100%); border: none;">
                    <i class="bi bi-send-fill" aria-hidden="true"></i> Submit review for moderation
                </button>
            </form>
        </div>
    </div>
</div>

