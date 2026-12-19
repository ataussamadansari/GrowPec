/* GrowPec Contact Page Scripts */
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('contactPageLeadForm');
    const message = document.getElementById('contactPageLeadMessage');
    const submitBtn = document.getElementById('contactPageSubmitBtn');

    if (!form || !message || !submitBtn) return;

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        message.style.display = 'none';
        message.className = 'contact-lead-message';

        const originalButton = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Sending...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (!response.ok || data.status !== 'success') {
                throw new Error(data.message || 'Unable to submit your enquiry. Please try again.');
            }

            message.className = 'contact-lead-message success';
            message.innerHTML =
                '<i class="bi bi-check-circle-fill me-1"></i> ' +
                (data.message || 'Thank you! Your enquiry has been submitted. Our expert counselor will contact you shortly.');
            message.style.display = 'block';

            form.reset();

            message.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        } catch (error) {
            message.className = 'contact-lead-message error';
            message.innerHTML =
                '<i class="bi bi-exclamation-circle-fill me-1"></i> ' +
                (error.message || 'Something went wrong. Please try again.');
            message.style.display = 'block';
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalButton;
        }
    });

    // Branch switcher for single map card
    const branchBtns = document.querySelectorAll('.branch-tab-btn');
    if (branchBtns.length > 0) {
        branchBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                branchBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const title = this.getAttribute('data-title');
                const address = this.getAttribute('data-address');
                const directions = this.getAttribute('data-directions');
                const frame = this.getAttribute('data-frame');

                const titleEl = document.getElementById('contactMapTitle');
                const addressEl = document.getElementById('contactMapAddressText');
                const directionsBtn = document.getElementById('contactMapDirectionsBtn');
                const iframeEl = document.getElementById('contactMapIframe');

                if (titleEl && title) titleEl.textContent = title;
                if (addressEl && address) addressEl.textContent = address;
                if (directionsBtn && directions) directionsBtn.href = directions;
                if (iframeEl && frame) iframeEl.src = frame;
            });
        });
    }
});
