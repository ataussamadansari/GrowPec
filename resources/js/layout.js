/* GrowPec Shared Layout Scripts (extracted from layouts/app.blade.php) */
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('gpConsultancyForm');
    const phoneInput = document.getElementById('gpConsultPhone');
    const submitButton = document.getElementById('gpConsultSubmit');

    if (!form) return;

    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (phoneInput && !/^[6-9]\d{9}$/.test(phoneInput.value)) {
            phoneInput.focus();
            return;
        }

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.innerHTML = `
                <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                <span>Submitting...</span>
            `;
        }

        // Submit in the background so the user stays on the same page.
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || data.status !== 'success') {
                throw new Error(data.message || 'Unable to submit your enquiry. Please try again.');
            }

            const successBox = document.getElementById('gpConsultSuccessBox');
            const successMsg = document.getElementById('gpConsultSuccessMessage');
            if (successMsg && data.message) {
                successMsg.textContent = data.message;
            }
            if (successBox) {
                successBox.classList.remove('d-none');
            }
            form.classList.add('d-none');

        } catch (error) {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.innerHTML = `
                    <i class="bi bi-send-fill"></i>
                    <span>Get Free Consultation</span>
                `;
            }

            let errorBox = document.getElementById('gpConsultError');
            if (!errorBox) {
                errorBox = document.createElement('div');
                errorBox.id = 'gpConsultError';
                errorBox.className = 'alert alert-danger py-2 px-3 mt-3 mb-0';
                form.prepend(errorBox);
            }
            errorBox.textContent = error.message;
        }
    });

    const modal = document.getElementById('counselingModal');

    if (modal) {
        modal.addEventListener('hidden.bs.modal', function () {
            form.reset();
            form.classList.remove('d-none');

            const successBox = document.getElementById('gpConsultSuccessBox');
            if (successBox) {
                successBox.classList.add('d-none');
            }

            const errorBox = document.getElementById('gpConsultError');
            if (errorBox) {
                errorBox.remove();
            }

            if (submitButton) {
                submitButton.disabled = false;
                submitButton.innerHTML = `
                    <i class="bi bi-send-fill"></i>
                    <span>Get Free Consultation</span>
                `;
            }
        });
    }
});

const GP_COMPARE = {
    STORAGE_KEY: 'growpec_compare_colleges',
    MAX_ITEMS: 4,

    get() {
        try {
            const raw = localStorage.getItem(this.STORAGE_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            console.error('Error reading compare storage', e);
            return [];
        }
    },

    save(list) {
        try {
            localStorage.setItem(this.STORAGE_KEY, JSON.stringify(list));
        } catch (e) {
            console.error('Error saving compare storage', e);
        }
        this.render();
        this.syncButtons();
    },

    toggle(college) {
        let list = this.get();
        const index = list.findIndex(item => item.slug === college.slug);

        if (index > -1) {
            list.splice(index, 1);
            this.save(list);
            this.showToast('Removed ' + college.name + ' from comparison.');
        } else {
            if (list.length >= this.MAX_ITEMS) {
                alert('You can compare a maximum of ' + this.MAX_ITEMS + ' colleges at a time. Please remove a college from the comparison dock first.');
                return;
            }
            list.push({
                id: college.id,
                slug: college.slug,
                name: college.name,
                logo: college.logo || ''
            });
            this.save(list);
            this.showToast('Added ' + college.name + ' to comparison.');
        }
    },

    remove(slug) {
        let list = this.get();
        const filtered = list.filter(item => item.slug !== slug);
        this.save(filtered);
    },

    clear() {
        this.save([]);
    },

    launch() {
        const list = this.get();
        if (list.length < 2) {
            alert('Please select at least 2 colleges to compare side-by-side.');
            return;
        }
        const slugs = list.map(item => encodeURIComponent(item.slug)).join(',');
        const compareUrl = document.getElementById('gpCompareDock')?.dataset.compareUrl || '/compare'; window.location.href = compareUrl + '?colleges=' + slugs;
    },

    render() {
        const dock = document.getElementById('gpCompareDock');
        const slotsContainer = document.getElementById('gpCompareSlots');
        const countBadge = document.getElementById('gpCompareCountBadge');
        const submitCount = document.getElementById('gpCompareSubmitCount');
        const submitBtn = document.getElementById('gpCompareSubmitBtn');

        if (!dock || !slotsContainer) return;

        const list = this.get();
        const count = list.length;

        if (count > 0) {
            dock.classList.add('is-visible');
        } else {
            dock.classList.remove('is-visible');
        }

        if (countBadge) countBadge.textContent = count + ' / ' + this.MAX_ITEMS;
        if (submitCount) submitCount.textContent = count;

        if (submitBtn) {
            if (count < 2) {
                submitBtn.classList.remove('btn-warning');
                submitBtn.classList.add('btn-secondary');
            } else {
                submitBtn.classList.remove('btn-secondary');
                submitBtn.classList.add('btn-warning');
            }
        }

        let html = '';
        for (let i = 0; i < this.MAX_ITEMS; i++) {
            if (i < count) {
                const item = list[i];
                const logoSrc = item.logo ? item.logo : 'https://placehold.co/60x60?text=' + encodeURIComponent(item.name.substring(0, 2));
                html += `
                    <div class="gp-compare-slot" title="${escapeHtml(item.name)}">
                        <button type="button" class="gp-compare-slot-remove" onclick="GP_COMPARE.remove('${escapeHtml(item.slug)}')">&times;</button>
                        <img src="${escapeHtml(logoSrc)}" class="gp-compare-slot-logo" alt="${escapeHtml(item.name)}">
                        <span class="gp-compare-slot-name">${escapeHtml(item.name)}</span>
                    </div>
                `;
            } else {
                html += `
                    <div class="gp-compare-slot gp-compare-slot-empty">
                        <i class="bi bi-plus-circle me-1"></i>
                        <span>Slot ${i + 1} Open</span>
                    </div>
                `;
            }
        }
        slotsContainer.innerHTML = html;
    },

    syncButtons() {
        const list = this.get();
        const activeSlugs = new Set(list.map(item => item.slug));

        document.querySelectorAll('.btn-add-compare').forEach(btn => {
            const slug = btn.getAttribute('data-college-slug');
            const textSpan = btn.querySelector('.compare-btn-text');
            const icon = btn.querySelector('i');

            if (activeSlugs.has(slug)) {
                btn.classList.add('is-active');
                if (textSpan) textSpan.textContent = btn.hasAttribute('data-full-label') ? 'In Compare' : 'Added';
                if (icon) {
                    icon.className = 'bi bi-check2-circle me-1';
                }
            } else {
                btn.classList.remove('is-active');
                if (textSpan) textSpan.textContent = btn.hasAttribute('data-full-label') ? 'Add to Compare' : 'Compare';
                if (icon) {
                    icon.className = 'bi bi-arrow-left-right me-1';
                }
            }
        });
    },

    showToast(msg) {
        let toastEl = document.getElementById('gpCompareToast');
        if (!toastEl) {
            toastEl = document.createElement('div');
            toastEl.id = 'gpCompareToast';
            toastEl.style.cssText = 'position:fixed;top:20px;right:20px;z-index:1090;background:#002B67;color:#fff;padding:10px 18px;border-radius:10px;font-size:0.85rem;box-shadow:0 4px 15px rgba(0,0,0,0.2);transition:opacity 0.3s;opacity:0;pointer-events:none;';
            document.body.appendChild(toastEl);
        }
        toastEl.textContent = msg;
        toastEl.style.opacity = '1';
        clearTimeout(this._toastTimer);
        this._toastTimer = setTimeout(() => {
            toastEl.style.opacity = '0';
        }, 2200);
    }
};

function toggleCollegeComparison(el) {
    const data = {
        id: el.getAttribute('data-college-id'),
        slug: el.getAttribute('data-college-slug'),
        name: el.getAttribute('data-college-name'),
        logo: el.getAttribute('data-college-logo') || ''
    };
    GP_COMPARE.toggle(data);
}

function clearAllCompareColleges() {
    GP_COMPARE.clear();
}

function minimizeCompareDock() {
    const dock = document.getElementById('gpCompareDock');
    if (dock) dock.classList.remove('is-visible');
}

function launchComparison() {
    GP_COMPARE.launch();
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function syncFixedHeaderOffset() {
    const header = document.querySelector('.gp-header');
    if (!header) return;

    const update = () => {
        const h = Math.ceil(header.getBoundingClientRect().height);
        if (h > 0) {
            document.documentElement.style.setProperty('--gp-header-height', h + 'px');
        }
    };

    const updateScrollState = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 8);
    };

    update();
    updateScrollState();
    window.addEventListener('resize', update, { passive: true });
    window.addEventListener('scroll', updateScrollState, { passive: true });
    window.addEventListener('load', update, { once: true });

    if (typeof ResizeObserver !== 'undefined') {
        new ResizeObserver(update).observe(header);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    syncFixedHeaderOffset();
    GP_COMPARE.render();
    GP_COMPARE.syncButtons();
});

window.addEventListener('storage', function (e) {
    if (e.key === GP_COMPARE.STORAGE_KEY) {
        GP_COMPARE.render();
        GP_COMPARE.syncButtons();
    }
});

// Expose globals for inline onclick handlers across Blade views
window.GP_COMPARE = GP_COMPARE;
window.toggleCollegeComparison = toggleCollegeComparison;
window.clearAllCompareColleges = clearAllCompareColleges;
window.minimizeCompareDock = minimizeCompareDock;
window.launchComparison = launchComparison;
window.escapeHtml = escapeHtml;
