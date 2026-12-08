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
    let transitionTimeoutId = null;

    const resolveSkeletonVariant = (url) => {
        const { pathname } = url;

        if (pathname.startsWith('/products/')) {
            return 'product';
        }

        if (pathname === '/cart' || pathname === '/checkout') {
            return 'cart';
        }

        if (
            pathname.startsWith('/my-orders')
            || pathname.startsWith('/orders/')
            || pathname.startsWith('/admin/orders')
        ) {
            return 'orders';
        }

        if (pathname.startsWith('/admin')) {
            return 'admin';
        }

        return 'default';
    };

    const hidePageTransition = () => {
        if (transitionTimeoutId !== null) {
            window.clearTimeout(transitionTimeoutId);
            transitionTimeoutId = null;
        }

        pageTransition.classList.remove('is-visible');
        pageTransition.hidden = true;
        pageTransition.dataset.variant = 'default';
        document.body.removeAttribute('aria-busy');
    };

    const showPageTransition = (variant = 'default') => {
        pageTransition.dataset.variant = variant;

        if (transitionTimeoutId !== null) {
            window.clearTimeout(transitionTimeoutId);
        }

        transitionTimeoutId = window.setTimeout(hidePageTransition, 12000);

        if (!pageTransition.hidden) {
            return;
        }

        pageTransition.hidden = false;
        document.body.setAttribute('aria-busy', 'true');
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

        if (
            !link
            || link.hasAttribute('download')
            || link.hasAttribute('data-requires-customer-auth')
            || link.hasAttribute('data-no-page-transition')
            || (link.target && link.target !== '_self')
        ) {
            return;
        }

        let destination;

        try {
            destination = new URL(link.href, window.location.href);
        } catch {
            return;
        }

        if (
            (destination.protocol !== 'http:' && destination.protocol !== 'https:')
            || destination.origin !== window.location.origin
            || (destination.pathname === window.location.pathname && destination.search === window.location.search)
        ) {
            return;
        }

        showPageTransition(resolveSkeletonVariant(destination));
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (
            event.defaultPrevented
            || !(form instanceof HTMLFormElement)
            || form.hasAttribute('data-no-page-transition')
            || (form.target && form.target !== '_self')
            || form.method.toLowerCase() === 'dialog'
        ) {
            return;
        }

        let destination;

        try {
            destination = new URL(form.getAttribute('action') || window.location.href, window.location.href);
        } catch {
            destination = new URL(window.location.href);
        }

        showPageTransition(resolveSkeletonVariant(destination));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !pageTransition.hidden) {
            hidePageTransition();
        }
    });

    window.addEventListener('pageshow', hidePageTransition);
}

const skeletonMediaContainers = document.querySelectorAll('[data-skeleton-media]');

skeletonMediaContainers.forEach((container) => {
    const mediaType = container.dataset.skeletonMedia;
    let fallbackTimerId = null;

    const markLoaded = () => {
        if (fallbackTimerId !== null) {
            window.clearTimeout(fallbackTimerId);
            fallbackTimerId = null;
        }

        container.classList.remove('is-skeleton-loading');
        container.classList.add('is-skeleton-loaded');
    };

    if (mediaType === 'image') {
        const img = container.querySelector('img');

        if (!img || img.complete) {
            markLoaded();
            return;
        }

        container.classList.add('is-skeleton-loading');
        img.addEventListener('load', markLoaded, { once: true });
        img.addEventListener('error', markLoaded, { once: true });
        return;
    }

    if (mediaType === 'iframe') {
        const iframe = container.querySelector('iframe');

        if (!iframe) {
            markLoaded();
            return;
        }

        container.classList.add('is-skeleton-loading');
        iframe.addEventListener('load', markLoaded, { once: true });
        fallbackTimerId = window.setTimeout(markLoaded, 6000);
        return;
    }

    if (mediaType === 'video') {
        const video = container.querySelector('video');

        if (!video || video.readyState >= 2) {
            markLoaded();
            return;
        }

        container.classList.add('is-skeleton-loading');
        video.addEventListener('loadeddata', markLoaded, { once: true });
        video.addEventListener('canplay', markLoaded, { once: true });
        video.addEventListener('error', markLoaded, { once: true });
        fallbackTimerId = window.setTimeout(markLoaded, 5000);
    }
});
