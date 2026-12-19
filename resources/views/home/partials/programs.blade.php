{{-- =========================================================
     10. 🎓 EXPLORE TOP PROGRAMS
     ========================================================= --}}
<section class="py-5 program-section">
    <canvas class="program-bg-canvas" id="programsAmbientCanvas" aria-hidden="true"></canvas>
    <div class="container">

        <div class="program-layout">

            <div class="program-grid">
                @foreach($popularCourses->take(4) as $course)
                <div class="col">
                    <a href="{{ route('colleges.regular') }}?courses[]={{ $course->slug }}"
                        class="program-card">

                        <div class="program-card-top">
                            <div class="program-icon-wrap">
                                <i class="bi bi-mortarboard"></i>
                            </div>
                        </div>

                        <div class="program-content">
                            <div class="program-name">
                                {{ $course->name }}
                            </div>

                            <div class="program-details">
                                @if(!empty($course->level))
                                <span class="program-detail">
                                    {{ $course->level }}
                                </span>
                                @endif

                                @if(!empty($course->duration))
                                <span class="program-detail">
                                    {{ $course->duration }}
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="program-footer">
                            <span class="program-footer-label">
                                Find Now
                            </span>
                        </div>

                    </a>
                </div>
                @endforeach
            </div>

            <div class="program-copy">
                <span class="program-copy-label">Find your next step</span>

                <h3 class="program-copy-title">
                    Explore popular programs
                </h3>

                <div class="program-copy-line"></div>

                <p class="program-copy-text">
                    Explore available courses, compare program level and duration, then find colleges offering the options that fit your plans.
                </p>
            </div>

        </div>

    </div>
</section>
