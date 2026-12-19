<div class="modal fade gp-consultancy-modal" id="counselingModal" tabindex="-1"
    aria-labelledby="counselingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="gp-consultancy-header">
                <button type="button" class="gp-consultancy-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>

                <div class="gp-consultancy-badge">
                    <i class="bi bi-stars"></i>
                    FREE EDUCATION GUIDANCE
                </div>

                <h2 class="gp-consultancy-title" id="counselingModalLabel">
                    Get Free Consultancy
                </h2>

                <p class="gp-consultancy-subtitle">
                    Tell us what you're looking for and our team will help you
                    find the right college, course or admission option.
                </p>
            </div>

            <div class="gp-consultancy-body">

                <div class="gp-consultancy-benefits">
                    <div class="gp-consultancy-benefit">
                        <i class="bi bi-person-check"></i>
                        <strong>Personal Guidance</strong>
                    </div>
                    <div class="gp-consultancy-benefit">
                        <i class="bi bi-mortarboard"></i>
                        <strong>College &amp; Course Help</strong>
                    </div>
                    <div class="gp-consultancy-benefit">
                        <i class="bi bi-currency-rupee"></i>
                        <strong>Free Consultation</strong>
                    </div>
                </div>

                <div id="gpConsultSuccessBox" class="d-none">
                    <div class="gp-consult-success text-center">
                        <div class="gp-success-icon">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <h3>Thank You!</h3>
                        <p id="gpConsultSuccessMessage">Your enquiry has been submitted. Our expert counselor will
                            contact you shortly.</p>
                        <button type="button" class="gp-success-close" data-bs-dismiss="modal">
                            Done
                        </button>
                    </div>
                </div>

                <form method="POST" action="{{ route('lead.submit') }}" id="gpConsultancyForm">
                    @csrf
                    <input type="hidden" name="source" value="consultancy_modal">

                    <div class="row g-3">

                        {{-- 1. Full Name --}}
                        <div class="col-md-6">
                            <label for="gpConsultName" class="gp-form-label">
                                Full Name <span>*</span>
                            </label>
                            <div class="gp-input-wrap">
                                <i class="bi bi-person"></i>
                                <input type="text" name="name" id="gpConsultName" class="gp-form-control"
                                    placeholder="Enter your name" autocomplete="name" required>
                            </div>
                        </div>

                        {{-- 2. Mobile Number --}}
                        <div class="col-md-6">
                            <label for="gpConsultPhone" class="gp-form-label">
                                Mobile Number <span>*</span>
                            </label>
                            <div class="gp-input-wrap">
                                <i class="bi bi-telephone"></i>
                                <input type="tel" name="phone" id="gpConsultPhone" class="gp-form-control"
                                    placeholder="10-digit mobile number" autocomplete="tel" inputmode="numeric"
                                    maxlength="10" required>
                            </div>
                        </div>

                        {{-- 3. Interested Course --}}
                        <div class="col-md-6">
                            <label for="gpConsultCourse" class="gp-form-label">
                                Interested Course
                                @if(isset($globalCourses) && $globalCourses->isNotEmpty())<span>*</span>@else<small
                                class="text-muted fw-normal">(Optional)</small>@endif
                            </label>
                            <div class="gp-input-wrap">
                                <i class="bi bi-mortarboard"></i>
                                <select name="course_id" id="gpConsultCourse" class="gp-form-control"
                                    @if(isset($globalCourses) && $globalCourses->isNotEmpty()) required @endif>
                                    <option value="">
                                        {{ (isset($globalCourses) && $globalCourses->isNotEmpty()) ? 'Select Interested Course *' : 'Select Interested Course (Optional)' }}
                                    </option>
                                    @if(isset($globalCourses) && $globalCourses->isNotEmpty())
                                        @foreach($globalCourses as $gCourse)
                                            <option value="{{ $gCourse->id }}">{{ $gCourse->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        {{-- 4. Preferred Study Mode --}}
                        <div class="col-md-6">
                            <label for="gpConsultMode" class="gp-form-label">
                                Study Mode Preference
                            </label>
                            <div class="gp-input-wrap">
                                <i class="bi bi-laptop"></i>
                                <select name="preferred_mode" id="gpConsultMode" class="gp-form-control">
                                    <option value="Any">Any Mode / Need Guidance</option>
                                    <option value="Regular">Regular Campus College</option>
                                    <option value="Online">Online / Distance Degree</option>
                                </select>
                            </div>
                        </div>

                        {{-- 5. Target College (Optional) --}}
                        <div class="col-12">
                            <label for="gpConsultCollege" class="gp-form-label">
                                Target College / University <small class="text-muted fw-normal">(Optional)</small>
                            </label>
                            <div class="gp-input-wrap">
                                <i class="bi bi-building"></i>
                                <select name="college_id" id="gpConsultCollege" class="gp-form-control">
                                    <option value="">Need College Recommendation / Not Decided Yet</option>
                                    @if(isset($globalColleges) && $globalColleges->isNotEmpty())
                                        @foreach($globalColleges as $gCol)
                                            <option value="{{ $gCol->id }}" {{ (isset($college) && $college->id === $gCol->id) ? 'selected' : '' }}>
                                                {{ $gCol->name }} @if(!empty($gCol->college_mode))
                                                ({{ ucfirst($gCol->college_mode) }}) @endif
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        {{-- 6. Current City --}}
                        <div class="col-md-6">
                            <label for="gpConsultCity" class="gp-form-label">City</label>
                            <div class="gp-input-wrap">
                                <i class="bi bi-geo-alt"></i>
                                <input type="text" name="city" id="gpConsultCity" class="gp-form-control"
                                    placeholder="Your current city" autocomplete="address-level2">
                            </div>
                        </div>

                        {{-- 7. Email Address (Optional) --}}
                        <div class="col-md-6">
                            <label for="gpConsultEmail" class="gp-form-label">
                                Email Address <small class="text-muted fw-normal">(Optional)</small>
                            </label>
                            <div class="gp-input-wrap">
                                <i class="bi bi-envelope"></i>
                                <input type="email" name="email" id="gpConsultEmail" class="gp-form-control"
                                    placeholder="Enter email address" autocomplete="email">
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="col-12 pt-1">
                            <button type="submit" class="gp-consultancy-submit" id="gpConsultSubmit">
                                <i class="bi bi-send-fill"></i>
                                <span>Get Free Consultation</span>
                            </button>
                        </div>
                    </div>
                </form>

                <div class="gp-consultancy-trust">
                    <i class="bi bi-shield-check"></i>
                    Your details are used only to respond to your enquiry.
                </div>
            </div>
        </div>
    </div>
</div>
