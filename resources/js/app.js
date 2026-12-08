const productCatalog = document.querySelector('[data-product-catalog]');

if (productCatalog) {
    const productCards = Array.from(productCatalog.querySelectorAll('[data-product-category]'));
    const filterButtons = Array.from(document.querySelectorAll('[data-product-filter]'));
    const productCount = document.querySelector('[data-product-count]');

    filterButtons.forEach((filterButton) => {
        filterButton.addEventListener('click', () => {
            const selectedCategory = filterButton.dataset.productFilter;
            let visibleCount = 0;

            productCards.forEach((productCard) => {
                const matchesCategory = selectedCategory === 'all'
                    || productCard.dataset.productCategory.trim().toLowerCase().startsWith(selectedCategory);

                productCard.hidden = !matchesCategory;
                visibleCount += Number(matchesCategory);
            });

            filterButtons.forEach((button) => {
                button.setAttribute('aria-pressed', String(button === filterButton));
            });

            productCount.textContent = `${visibleCount} items to get rolling`;
        });
    });
}

const pageTransition = document.querySelector('[data-page-transition]');

if (pageTransition) {
    const showPageTransition = () => {
        if (!pageTransition.hidden) {
            return;
        }

        pageTransition.hidden = false;
        requestAnimationFrame(() => pageTransition.classList.add('is-visible'));
    };

    document.addEventListener('click', (event) => {
        if (
            event.defaultPrevented
            || event.button !== 0
            || event.metaKey
            || event.ctrlKey
            || event.shiftKey
            || event.altKey
            || !(event.target instanceof Element)
        ) {
            return;
        }

        const link = event.target.closest('a[href]');

        if (!link || link.hasAttribute('download') || (link.target && link.target !== '_self')) {
            return;
        }

        const destination = new URL(link.href, window.location.href);

        if (
            destination.origin !== window.location.origin
            || (destination.pathname === window.location.pathname && destination.search === window.location.search)
        ) {
            return;
        }

        showPageTransition();
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (
            event.defaultPrevented
            || !(form instanceof HTMLFormElement)
            || (form.target && form.target !== '_self')
            || form.method.toLowerCase() === 'dialog'
        ) {
            return;
        }

        showPageTransition();
    });

    window.addEventListener('pageshow', () => {
        pageTransition.classList.remove('is-visible');
        pageTransition.hidden = true;
    });
}
