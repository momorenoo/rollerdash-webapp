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
