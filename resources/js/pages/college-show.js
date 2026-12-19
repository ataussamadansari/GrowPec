/* GrowPec College Detail Scripts */
    document.addEventListener('DOMContentLoaded', function() {

        /* ── Quick Jump: reliable fixed sidebar, bounded to content ─────
           The column remains in the Bootstrap grid as the anchor.
           The nav becomes fixed only while the main content is in view,
           then becomes absolute at the exact bottom of .c-detail-main. */
        const quickJumpWrap = document.querySelector('.c-detail-main');
        const quickJumpCol = document.querySelector('.c-detail-main .c-quick-jump-col');
        const quickJump = document.querySelector('.c-detail-main .c-quick-jump-col .c-nav');
        const pageFooter = document.querySelector('footer, .site-footer, #site-footer, [data-site-footer]');

        let quickJumpRaf = null;

        function updateQuickJumpDrawer() {
            if (!quickJumpWrap || !quickJumpCol || !quickJump) return;

            if (window.innerWidth < 768) {
                quickJump.classList.remove('is-fixed', 'is-end');
                quickJump.style.removeProperty('--quick-jump-width');
                quickJump.style.removeProperty('--quick-jump-left');
                quickJump.style.removeProperty('--quick-jump-end');
                return;
            }

            const headerOffset = 82;
            const bottomGap = 40;

            /* Measure before changing position so dimensions stay stable. */
            quickJump.classList.remove('is-fixed', 'is-end');

            const wrapRect = quickJumpWrap.getBoundingClientRect();
            const colRect = quickJumpCol.getBoundingClientRect();
            const navRect = quickJump.getBoundingClientRect();

            const wrapTop = wrapRect.top + window.scrollY;
            const wrapBottom = wrapRect.bottom + window.scrollY;
            const navHeight = navRect.height;

            /*
             * Never allow Quick Jump to enter the footer.
             * The main detail section is already the primary boundary, but
             * we also use the real footer position as a hard safety boundary.
             */
            let footerTop = Infinity;
            if (pageFooter) {
                const footerRect = pageFooter.getBoundingClientRect();
                footerTop = footerRect.top + window.scrollY;
            }

            const safeBottom = Math.min(wrapBottom, footerTop);
            const startScroll = Math.max(0, wrapTop - headerOffset);
            const endScroll = safeBottom - navHeight - bottomGap;
            const currentScroll = window.scrollY;

            const width = Math.round(colRect.width);
            const left = Math.round(colRect.left);

            quickJump.style.setProperty('--quick-jump-width', width + 'px');
            quickJump.style.setProperty('--quick-jump-left', left + 'px');

            if (currentScroll < startScroll) {
                /* Normal position at the top of the main detail section. */
                quickJump.style.setProperty('--quick-jump-end', '0px');
                return;
            }

            if (currentScroll >= endScroll) {
                /* Stop at the bottom of the main content, not the viewport. */
                /* Position the sidebar at the last safe point before the
                   detail section/footer boundary. */
                const safeBottomInsideWrap = Math.min(
                    quickJumpWrap.offsetHeight,
                    Math.max(0, footerTop - wrapTop)
                );

                const endTop = Math.max(
                    0,
                    Math.round(safeBottomInsideWrap - navHeight - bottomGap)
                );

                quickJump.style.setProperty('--quick-jump-end', endTop + 'px');
                quickJump.classList.add('is-end');
                return;
            }

            /* Main scrolling area: fixed like the reference layout. */
            quickJump.classList.add('is-fixed');
        }

        function scheduleQuickJumpUpdate() {
            if (quickJumpRaf) return;
            quickJumpRaf = requestAnimationFrame(() => {
                quickJumpRaf = null;
                updateQuickJumpDrawer();
            });
        }

        updateQuickJumpDrawer();
        window.addEventListener('scroll', scheduleQuickJumpUpdate, {
            passive: true
        });
        window.addEventListener('resize', scheduleQuickJumpUpdate, {
            passive: true
        });
        window.addEventListener('load', scheduleQuickJumpUpdate);

        /* ── Scroll Spy (desktop sidebar + mobile bar) ──────────────── */
        const allNavLinks = document.querySelectorAll('.c-nav__link[data-target], .c-nav-mobile__link[data-target]');
        const sectionIds = [...new Set([...allNavLinks].map(l => l.dataset.target))];
        const sections = sectionIds.map(id => document.getElementById(id)).filter(Boolean);

        allNavLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.getElementById(this.dataset.target);
                if (!target) return;
                const offset = window.innerWidth < 992 ? 58 : 0;
                const top = target.getBoundingClientRect().top + window.scrollY - offset - 10;
                window.scrollTo({
                    top,
                    behavior: 'smooth'
                });
            });
        });

        function updateActiveNav() {
            const scrollY = window.scrollY + (window.innerWidth < 992 ? 80 : 120);
            let current = sectionIds[0];
            sections.forEach(sec => {
                if (sec && sec.offsetTop <= scrollY) current = sec.id;
            });
            allNavLinks.forEach(l => {
                l.classList.toggle('active', l.dataset.target === current);
            });
        }

        window.addEventListener('scroll', updateActiveNav, {
            passive: true
        });
        updateActiveNav();

        /* ── State → City Cascade ───────────────────────────────────── */
        const stateEl = document.getElementById('formState');
        const cityEl = document.getElementById('formCity');

        if (stateEl && cityEl) {
            stateEl.addEventListener('change', function() {
                const stateId = this.options[this.selectedIndex]?.dataset?.id;
                cityEl.innerHTML = '<option value="">Loading…</option>';
                if (!stateId) {
                    cityEl.innerHTML = '<option value="">Current City *</option>';
                    return;
                }
                fetch(`/api/states/${stateId}/cities`)
                    .then(r => r.ok ? r.json() : Promise.reject())
                    .then(cities => {
                        cityEl.innerHTML = '<option value="">Current City *</option>';
                        cities.forEach(c => {
                            const opt = new Option(c.name, c.name);
                            cityEl.add(opt);
                        });
                    })
                    .catch(() => {
                        cityEl.innerHTML = '<option value="">Current City *</option>';
                    });
            });
        }

        /* ── AJAX Lead Form ─────────────────────────────────────────── */
        const form = document.getElementById('leadForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('leadFormBtn');
                const msg = document.getElementById('leadFormMsg');
                btn.disabled = true;
                btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Submitting…';

                fetch(this.dataset.submitUrl || this.action || "/lead/submit", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: new FormData(this),
                    })
                    .then(r => r.json())
                    .then(data => {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Get Free Counselling';
                        if (data.status === 'success') {
                            msg.innerHTML = `<div class="alert alert-success py-2 small text-center rounded-pill mb-3">${data.message}</div>`;
                            form.reset();
                            cityEl && (cityEl.innerHTML = '<option value="">Current City *</option>');
                        } else {
                            msg.innerHTML = `<div class="alert alert-warning py-2 small text-center rounded-pill mb-3">${data.message ?? 'Please check the form.'}</div>`;
                        }
                    })
                    .catch(() => {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Get Free Counselling';
                        msg.innerHTML = `<div class="alert alert-danger py-2 small text-center rounded-pill mb-3">Something went wrong. Please try again.</div>`;
                    });
            });
        }

        /* ── Interactive Star Rating Picker ───────────────────────────── */
        const ratingWidget = document.getElementById('starRatingWidget');
        const ratingHint = document.getElementById('ratingHintText');
        if (ratingWidget && ratingHint) {
            const hints = {
                1: '1 Star — Poor',
                2: '2 Stars — Fair',
                3: '3 Stars — Good',
                4: '4 Stars — Very Good',
                5: '5 Stars — Excellent'
            };
            const radios = ratingWidget.querySelectorAll('input[type="radio"]');
            radios.forEach(radio => {
                radio.addEventListener('change', function() {
                    ratingHint.textContent = hints[this.value] || ('Selected ' + this.value + ' Stars');
                    ratingHint.style.color = '#B45309';
                });
                if (radio.checked) {
                    ratingHint.textContent = hints[radio.value] || '';
                    ratingHint.style.color = '#B45309';
                }
            });
        }

        /* ── College Review Live Character Counter ───────────────────── */
        const collegeReviewTextarea = document.querySelector('#collegeReviewForm textarea[name="review"]');
        const collegeCharCounter = document.getElementById('collegeReviewCharCounter');
        if (collegeReviewTextarea && collegeCharCounter) {
            collegeReviewTextarea.addEventListener('input', function() {
                const count = this.value.length;
                collegeCharCounter.textContent = `${count} / 1500 chars (min 15)`;
                collegeCharCounter.style.color = count < 15 ? '#DC2626' : (count > 1400 ? '#D97706' : '#64748B');
            });
        }
    });
