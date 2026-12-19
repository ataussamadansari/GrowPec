/* GrowPec Home Page Scripts (extracted from home.blade.php) */
const GP_HOME = window.GP_HOME_CONFIG || {};

document.addEventListener('DOMContentLoaded', function() {
    const initAmbientCanvas = (canvasId, sectionSelector, density = 30) => {
        const canvas = document.getElementById(canvasId);
        const section = document.querySelector(sectionSelector);

        if (!canvas || !section) return;

        const context = canvas.getContext('2d');
        if (!context) return;

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let width = 0;
        let height = 0;
        let animationFrame = null;
        let particles = [];

        const resize = () => {
            const bounds = section.getBoundingClientRect();
            const pixelRatio = Math.min(window.devicePixelRatio || 1, 2);
            width = bounds.width;
            height = bounds.height;
            canvas.width = Math.round(width * pixelRatio);
            canvas.height = Math.round(height * pixelRatio);
            canvas.style.width = `${width}px`;
            canvas.style.height = `${height}px`;
            context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);

            const count = Math.min(56, Math.max(18, Math.round(width / density)));
            particles = Array.from({ length: count }, () => ({
                x: Math.random() * width,
                y: Math.random() * height,
                radius: Math.random() * 2 + .8,
                speed: Math.random() * .2 + .05,
                phase: Math.random() * Math.PI * 2,
                color: Math.random() > .55 ? '0, 125, 85' : '0, 43, 103'
            }));
        };

        const draw = (time = 0) => {
            context.clearRect(0, 0, width, height);

            particles.forEach((particle, index) => {
                const x = particle.x + Math.sin(time * .00045 + particle.phase) * 8;
                const y = (particle.y - time * particle.speed * .025 + height) % height;
                const alpha = .13 + ((Math.sin(time * .001 + particle.phase) + 1) * .1);

                context.beginPath();
                context.arc(x, y, particle.radius, 0, Math.PI * 2);
                context.fillStyle = `rgba(${particle.color}, ${alpha})`;
                context.fill();

                const neighbor = particles[index + 1];
                if (neighbor) {
                    const neighborY = (neighbor.y - time * neighbor.speed * .025 + height) % height;
                    const distance = Math.hypot(x - neighbor.x, y - neighborY);
                    if (distance < 135) {
                        context.beginPath();
                        context.moveTo(x, y);
                        context.lineTo(neighbor.x, neighborY);
                        context.strokeStyle = `rgba(${particle.color}, ${.07 * (1 - distance / 135)})`;
                        context.lineWidth = 1;
                        context.stroke();
                    }
                }
            });

            if (!reduceMotion.matches) {
                animationFrame = window.requestAnimationFrame(draw);
            }
        };

        const start = () => {
            if (animationFrame) window.cancelAnimationFrame(animationFrame);
            resize();
            draw();
        };

        start();
        window.addEventListener('resize', start, { passive: true });
        reduceMotion.addEventListener?.('change', start);
    };

    initAmbientCanvas('admissionHeroCanvas', '.admission-hero-section', 30);
    initAmbientCanvas('programsAmbientCanvas', '.program-section', 36);

    const input = document.getElementById('homeSearchInput');
    const results = document.getElementById('homeSearchResults');
    const form = document.getElementById('homeSearchForm');

    if (!input || !results || !form) return;

    let timer = null;
    let controller = null;

    const escapeHtml = (value) => {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    };

    const showState = (html) => {
        results.innerHTML = html;
        results.classList.remove('d-none');
    };

    const hideResults = () => {
        results.classList.add('d-none');
        results.innerHTML = '';
    };

    input.addEventListener('input', function() {
        const query = this.value.trim();

        clearTimeout(timer);

        if (controller) {
            controller.abort();
            controller = null;
        }

        if (query.length < 2) {
            hideResults();
            return;
        }

        showState('<div class="live-search-state"><i class="bi bi-hourglass-split me-1"></i> Searching...</div>');

        timer = setTimeout(() => {
            controller = new AbortController();

            fetch(`${GP_HOME.liveSearchUrl || '/api/live-search'}?q=${encodeURIComponent(query)}`, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: controller.signal
                })
                .then(response => {
                    if (!response.ok) throw new Error('Search request failed');
                    return response.json();
                })
                .then(data => {
                    const colleges = Array.isArray(data.colleges) ? data.colleges : [];
                    const courses = Array.isArray(data.courses) ? data.courses : [];

                    if (!colleges.length && !courses.length) {
                        showState(`
                    <i class="bi bi-search me-1"></i>
                    No matching colleges or courses found.
                `);
                        return;
                    }

                    let html = '';

                    if (colleges.length) {
                        html += '<div class="live-search-group-title">Colleges & Universities</div>';

                        colleges.forEach(college => {
                            const url = `${GP_HOME.collegeBaseUrl || '/college'}/${encodeURIComponent(college.slug)}`;
                            const city = college.city ? escapeHtml(college.city) : 'India';
                            const mode = college.college_mode ?
                                escapeHtml(String(college.college_mode).toUpperCase()) :
                                'COLLEGE';

                            html += `
                        <a href="${url}" class="live-search-item">
                            <div>
                                <div class="live-search-name">${escapeHtml(college.name)}</div>
                                <div class="live-search-meta">
                                    <i class="bi bi-geo-alt-fill me-1"></i>${city}
                                </div>
                            </div>
                            <span class="live-search-type">${mode}</span>
                        </a>
                    `;
                        });
                    }

                    if (courses.length) {
                        html += '<div class="live-search-group-title">Programs / Courses</div>';

                        courses.forEach(course => {
                            const url = `${GP_HOME.regularCollegesUrl || '/colleges'}?courses[]=${encodeURIComponent(course.slug)}`;
                            const level = course.level ? escapeHtml(course.level) : 'Program';

                            html += `
                        <a href="${url}" class="live-search-item">
                            <div>
                                <div class="live-search-name">
                                    <i class="bi bi-mortarboard-fill text-warning me-1"></i>
                                    ${escapeHtml(course.name)}
                                </div>
                            </div>
                            <span class="live-search-type">${level}</span>
                        </a>
                    `;
                        });
                    }

                    html += `
                <div class="live-search-footer">
                    <a href="${GP_HOME.regularCollegesUrl || '/colleges'}?search=${encodeURIComponent(query)}">
                        View all results for "${escapeHtml(query)}"
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            `;

                    showState(html);
                })
                .catch(error => {
                    if (error.name !== 'AbortError') {
                        hideResults();
                    }
                });
        }, 220);
    });

    form.addEventListener('submit', function() {
        input.value = input.value.trim();
    });

    document.addEventListener('click', function(event) {
        if (!form.contains(event.target)) {
            hideResults();
        }
    });

    input.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            hideResults();
            input.blur();
        }
    });
});

// Keep homepage live-search results visible directly below the search bar.
function normalizeHomeLiveSearchDropdown() {
    const dropdown = document.querySelector('.home-live-search-dropdown');
    if (!dropdown) return;

    dropdown.style.maxHeight = 'none';
    dropdown.style.overflow = 'visible';

    dropdown.querySelectorAll('*').forEach((el) => {
        const style = window.getComputedStyle(el);
        if (style.overflowY === 'auto' || style.overflowY === 'scroll') {
            el.style.maxHeight = 'none';
            el.style.overflowY = 'visible';
        }
    });
}

const homeSearchInput = document.getElementById('homeSearchInput');

homeSearchInput?.addEventListener('input', () => {
    requestAnimationFrame(normalizeHomeLiveSearchDropdown);
    setTimeout(normalizeHomeLiveSearchDropdown, 80);
});

homeSearchInput?.addEventListener('focus', () => {
    requestAnimationFrame(normalizeHomeLiveSearchDropdown);
});

// Premium Star Rating & Physics for Website Review Modal
const starGroup = document.getElementById('starRatingGroup');
if (starGroup) {
    const starItems = starGroup.querySelectorAll('.gp-star-item');
    const ratingInput = document.getElementById('selectedRatingInput');
    const ratingText = document.getElementById('starRatingText');
    const labels = {
        1: '★☆☆☆☆ Poor (1/5)',
        2: '★★☆☆☆ Needs Improvement (2/5)',
        3: '★★★☆☆ Average (3/5)',
        4: '★★★★☆ Very Good (4/5)',
        5: '★★★★★ Outstanding (5/5)'
    };

    let currentRating = parseInt(ratingInput?.value || 5, 10);

    const renderStars = (rating) => {
        starItems.forEach(item => {
            const starVal = parseInt(item.getAttribute('data-star'), 10);
            if (starVal <= rating) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
            item.setAttribute('aria-checked', starVal === rating ? 'true' : 'false');
        });
        if (ratingText && labels[rating]) {
            ratingText.textContent = labels[rating];
        }
    };

    const setRating = (rating) => {
        currentRating = rating;
        if (ratingInput) {
            ratingInput.value = rating;
        }
        renderStars(rating);
    };

    starItems.forEach(item => {
        const val = parseInt(item.getAttribute('data-star'), 10);

        // Hover preview
        item.addEventListener('mouseenter', () => {
            renderStars(val);
        });

        // Click lock
        item.addEventListener('click', () => {
            setRating(val);
        });

        // Keyboard navigation
        item.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight' || e.key === 'ArrowUp') {
                e.preventDefault();
                const next = Math.min(5, currentRating + 1);
                setRating(next);
                starItems[next - 1]?.focus();
            } else if (e.key === 'ArrowLeft' || e.key === 'ArrowDown') {
                e.preventDefault();
                const prev = Math.max(1, currentRating - 1);
                setRating(prev);
                starItems[prev - 1]?.focus();
            } else if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                setRating(val);
            } else if (['1', '2', '3', '4', '5'].includes(e.key)) {
                setRating(parseInt(e.key, 10));
            }
        });
    });

    starGroup.addEventListener('mouseleave', () => {
        renderStars(currentRating);
    });

    // Live Character Counter
    const reviewTextarea = document.getElementById('review_body');
    const charCounter = document.getElementById('reviewCharCounter');
    if (reviewTextarea && charCounter) {
        reviewTextarea.addEventListener('input', function() {
            const count = this.value.length;
            charCounter.textContent = `${count} / 1500 chars (min 15)`;
            charCounter.style.color = count < 15 ? '#DC2626' : (count > 1400 ? '#D97706' : '#64748B');
        });
    }
}

// =========================================================
// DIRECT OPEN WEBSITE REVIEW RATING DIALOG BY LINK
// Handles links like:
// - /reviews/write
// - /rate-us
// - /?write_review=1
// - /?write=1
// - /#write-review or /#websiteReviewModal
// - /?write_review=1&rating=5
// =========================================================
function handleDirectOpenReviewModal() {
    const urlParams = new URLSearchParams(window.location.search);
    const hash = (window.location.hash || '').toLowerCase();
    const hasFormErrors = Boolean(GP_HOME.hasReviewErrors);

    const shouldOpen =
        hasFormErrors ||
        urlParams.get('write_review') === '1' ||
        urlParams.get('write') === '1' ||
        urlParams.get('review') === 'open' ||
        urlParams.get('review') === 'write' ||
        urlParams.get('review') === '1' ||
        urlParams.get('rate') === '1' ||
        urlParams.get('rating_dialog') === '1' ||
        hash === '#write-review' ||
        hash === '#writereview' ||
        hash === '#websitereviewmodal' ||
        hash === '#rate-us' ||
        hash === '#rate-growpec';

    if (!shouldOpen) return;

    const modalEl = document.getElementById('websiteReviewModal');
    if (!modalEl) return;

    // Optional pre-select rating from URL parameter (?rating=1..5)
    const ratingParam = parseInt(urlParams.get('rating'), 10);
    if (!isNaN(ratingParam) && ratingParam >= 1 && ratingParam <= 5) {
        const starItem = modalEl.querySelector(`.gp-star-item[data-star="${ratingParam}"]`);
        if (starItem) {
            starItem.click();
        }
    }

    const openModalInstance = () => {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
            modalInstance.show();

            modalEl.addEventListener('shown.bs.modal', function onShown() {
                const reviewerNameInput = document.getElementById('reviewer_name');
                if (reviewerNameInput && !hasFormErrors) {
                    reviewerNameInput.focus();
                }
                if (!hasFormErrors && window.history && typeof window.history.replaceState === 'function') {
                    window.history.replaceState({}, '', window.location.pathname);
                }
                modalEl.removeEventListener('shown.bs.modal', onShown);
            });
        }
    };

    // If Bootstrap is already loaded, show with a smooth microtask delay
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        setTimeout(openModalInstance, 120);
    } else {
        let retries = 0;
        const retryInterval = setInterval(() => {
            retries++;
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                clearInterval(retryInterval);
                openModalInstance();
            } else if (retries > 25) {
                clearInterval(retryInterval);
            }
        }, 100);
    }
}

// Direct open execution on page load
handleDirectOpenReviewModal();

// Listen to hash change (e.g. clicking an anchor #write-review)
window.addEventListener('hashchange', handleDirectOpenReviewModal);

// Global copy direct review link function
window.copyGrowPecReviewLink = function(buttonElement) {
    const reviewUrl = GP_HOME.writeReviewUrl || '/reviews/write';
    const copyToClipboard = (text) => {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }
        return new Promise((resolve, reject) => {
            const tempInput = document.createElement('input');
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            try {
                const ok = document.execCommand('copy');
                document.body.removeChild(tempInput);
                ok ? resolve() : reject();
            } catch (e) {
                document.body.removeChild(tempInput);
                reject(e);
            }
        });
    };

    copyToClipboard(reviewUrl).then(() => {
        if (!buttonElement) return;
        const originalHtml = buttonElement.innerHTML;
        buttonElement.innerHTML = '<i class="bi bi-check2 text-emerald-600"></i> Copied!';
        buttonElement.classList.add('border-emerald-500');
        setTimeout(() => {
            buttonElement.innerHTML = originalHtml;
            buttonElement.classList.remove('border-emerald-500');
        }, 2500);
    }).catch(() => {
        prompt('Copy direct review dialog link:', reviewUrl);
    });
};

// Animate Progress Bar Meters on Scroll Reveal
if ('IntersectionObserver' in window) {
    const meterTracks = document.querySelectorAll('.growpec-reviews-section .gp-meter-fill');
    if (meterTracks.length > 0) {
        const initialWidths = Array.from(meterTracks).map(el => el.style.width);
        meterTracks.forEach(el => { el.style.width = '0%'; });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    meterTracks.forEach((el, idx) => {
                        setTimeout(() => {
                            el.style.width = initialWidths[idx] || '0%';
                        }, idx * 60);
                    });
                    observer.disconnect();
                }
            });
        }, { threshold: 0.2 });

        const summaryCard = document.querySelector('.gp-review-summary-card');
        if (summaryCard) observer.observe(summaryCard);
    }
}


// Review carousel: advance one card every 2 seconds; arrows and Read more work without a page reload.
(() => {
    const track = document.getElementById('gpTestimonialTrack');
    if (!track || track.dataset.carouselReady === '1') return;
    track.dataset.carouselReady = '1';
    const cards = Array.from(track.querySelectorAll('.gp-testimonial-card'));
    const prev = document.getElementById('gpReviewsPrev');
    const next = document.getElementById('gpReviewsNext');
    if (!cards.length) return;

    const cardStep = () => {
        const first = cards[0];
        if (!first) return track.clientWidth;
        const styles = window.getComputedStyle(track);
        const gap = parseFloat(styles.columnGap || styles.gap || '0') || 0;
        return first.getBoundingClientRect().width + gap;
    };
    const move = (direction) => {
        const max = track.scrollWidth - track.clientWidth;
        if (max <= 2) return;
        const step = cardStep();
        if (direction > 0 && track.scrollLeft >= max - 4) {
            track.scrollTo({ left: 0, behavior: 'smooth' });
        } else if (direction < 0 && track.scrollLeft <= 4) {
            track.scrollTo({ left: max, behavior: 'smooth' });
        } else {
            track.scrollBy({ left: direction * step, behavior: 'smooth' });
        }
    };
    prev?.addEventListener('click', () => move(-1));
    next?.addEventListener('click', () => move(1));

    track.querySelectorAll('.gp-review-read-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            const copy = button.closest('.gp-testimonial-review-copy');
            const preview = copy?.querySelector('.gp-review-preview');
            const full = copy?.querySelector('.gp-review-full');
            if (!preview || !full) return;
            const isExpanded = button.getAttribute('aria-expanded') === 'true';
            const shouldExpand = !isExpanded;
            preview.hidden = shouldExpand;
            full.hidden = !shouldExpand;
            button.setAttribute('aria-expanded', shouldExpand ? 'true' : 'false');
            button.textContent = shouldExpand ? 'Read less' : 'Read more';
        });
    });

    if (cards.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    let timer = null;
    let resumeTimer = null;
    const stop = () => { if (timer) window.clearInterval(timer); timer = null; };
    const start = () => {
        stop();
        if (document.hidden) return;
        timer = window.setInterval(() => {
            if (!track.matches(':hover') && !track.contains(document.activeElement) && !track.dataset.userInteracting) move(1);
        }, 2000);
    };
    const pauseBriefly = () => {
        track.dataset.userInteracting = '1';
        stop();
        if (resumeTimer) window.clearTimeout(resumeTimer);
        resumeTimer = window.setTimeout(() => {
            delete track.dataset.userInteracting;
            start();
        }, 2200);
    };
    track.addEventListener('pointerdown', pauseBriefly, { passive:true });
    track.addEventListener('touchstart', pauseBriefly, { passive:true });
    track.addEventListener('wheel', pauseBriefly, { passive:true });
    track.addEventListener('mouseenter', stop);
    track.addEventListener('mouseleave', start);
    track.addEventListener('focusin', stop);
    track.addEventListener('focusout', () => window.setTimeout(start, 250));
    prev?.addEventListener('click', pauseBriefly);
    next?.addEventListener('click', pauseBriefly);
    document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
    start();
})();

