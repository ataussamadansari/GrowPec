/* GrowPec College Listing Scripts */
    // Mobile filter side drawer
    const mobileFilterToggle = document.getElementById('mobileFilterToggle');
    const mobileFilterPanel = document.getElementById('mobileFilterPanel');
    const mobileFilterOverlay = document.getElementById('mobileFilterOverlay');

    function toggleMobileFilters(forceOpen = null) {
        if (!mobileFilterToggle || !mobileFilterPanel) return;

        const shouldOpen = forceOpen === null ?
            !mobileFilterPanel.classList.contains('is-open') :
            forceOpen;

        mobileFilterPanel.classList.toggle('is-open', shouldOpen);
        mobileFilterOverlay?.classList.toggle('is-open', shouldOpen);
        document.body.classList.toggle('filter-drawer-open', shouldOpen);

        mobileFilterToggle.setAttribute(
            'aria-expanded',
            shouldOpen ? 'true' : 'false'
        );
    }

    mobileFilterToggle?.addEventListener('click', () => toggleMobileFilters());
    mobileFilterOverlay?.addEventListener('click', () => toggleMobileFilters(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') toggleMobileFilters(false);
    });



    // 1. Auto-submit filter on any checkbox change
    document.querySelectorAll('.filter-checkbox').forEach(input => {
        input.addEventListener('change', () => {
            document.getElementById('filterForm').submit();
        });
    });


    // 2. Real-time Instant Search inside Filter Lists
    document.querySelectorAll('.filter-inner-search').forEach(searchBox => {
        searchBox.addEventListener('keyup', function() {
            const targetContainer = document.querySelector(this.getAttribute('data-target'));
            const term = this.value.toLowerCase().trim();
            const items = targetContainer.querySelectorAll('.filter-item-row');
            items.forEach(item => {
                const label = item.querySelector('label').innerText.toLowerCase();
                if (label.includes(term)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
