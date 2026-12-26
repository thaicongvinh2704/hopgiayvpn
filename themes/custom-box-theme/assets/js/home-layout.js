(() => {
    'use strict';

    const home = document.querySelector('main[data-home-page]');
    if (!home) return;

    const mobile = window.matchMedia('(max-width: 767px)');
    const find = selector => home.querySelector(selector);
    const categories = find('#packaging-categories');
    const grid = find('#home-packaging-category-cards');
    const more = find('.more-cats');
    const headerSearch = document.querySelector('.header-row .mobile-search-toggle');

    // Move existing nodes, never clone product links or move the active quote form.
    // The placeholders restore the exact source order on rotation or resize.
    const positions = new Map();
    function move(node, reference, method) {
        if (!node || !reference) return;
        const marker = document.createComment('home layout');
        node.before(marker);
        positions.set(node, marker);
        reference[method](node);
    }

    const shortcut = document.createElement('a');
    shortcut.className = 'category-jump';
    shortcut.href = '#packaging-categories';
    shortcut.textContent = 'Categories';

    const productWrap = document.createElement('div');
    productWrap.className = 'mobile-products-wrap';
    const container = document.createElement('div');
    container.className = 'container mobile-products';
    productWrap.append(container);
    const guide = document.createElement('div');
    guide.className = 'category-info';

    function syncGrid(expanded) {
        if (!grid || !more) return;
        const count = grid.children.length;
        const limit = mobile.matches ? 6 : grid.querySelectorAll('.is-priority-category').length;
        more.hidden = count <= limit;
        grid.classList.toggle('expanded', expanded);
        grid.classList.add('has-toggle');
        more.setAttribute('aria-expanded', String(expanded));
        more.textContent = expanded ? 'Show fewer categories' :
            (mobile.matches ? 'View all ' + count + ' categories' : 'Show all categories');
    }

    function arrange() {
        if (mobile.matches) {
            const factory = find('.home-factory-tour');
            const products = find('.home-factory-tour__products');
            const order = find('#partner .container');
            const hero = find('.hero');
            move(categories, hero, 'after');
            if (products && categories) {
                categories.after(productWrap);
                move(products, container, 'append');
            }
            move(find('.featured-paper-bags-section'), factory, 'before');
            move(find('.home-client-brands'), factory, 'after');
            move(find('.hero-features'), order?.querySelector('p'), 'after');
            move(find('.hero-buttons'), order, 'append');
            move(find('.home-supplier-comparison'), find('#quote'), 'after');
            move(find('.hero-eyebrow'), find('.hero-intro p'), 'before');
            if (grid && categories) {
                grid.after(guide);
                move(categories.querySelector('.home-packaging-category-eyebrow'), guide, 'append');
                move(categories.querySelector('.home-packaging-category-head p'), guide, 'append');
                const bag = grid.querySelector('[data-category-slug="paper-bags-with-logo"]');
                if (bag && grid.children[2] !== bag) move(bag, grid.children[2], 'before');
                headerSearch?.before(shortcut);
            }
        } else {
            positions.forEach((marker, node) => marker.replaceWith(node));
            positions.clear();
            productWrap.remove();
            guide.remove();
            shortcut.remove();
        }
        syncGrid(false);
    }

    arrange();
    mobile.addEventListener('change', arrange);
    shortcut.addEventListener('click', () => syncGrid(false));
    more?.addEventListener('click', () => {
        const expand = !grid.classList.contains('expanded');
        const firstNew = mobile.matches ? grid.children[6] : grid.querySelector('.is-additional-category');
        syncGrid(expand);
        const target = expand ? firstNew : grid.querySelector('a');
        target?.focus({ preventScroll: true });
        (expand && firstNew ? firstNew : categories).scrollIntoView({ block: 'start' });
    });

    function showSample() {
        const sample = find('#home-sample-approval details');
        if (sample && location.hash === '#home-sample-approval') sample.open = true;
    }
    showSample();
    window.addEventListener('hashchange', showSample);
    find('a[href="#home-sample-approval"]')?.addEventListener('click', () => {
        const sample = find('#home-sample-approval details');
        if (sample) sample.open = true;
    });

    const viewport = find('.featured-paper-bags-viewport');
    const controls = find('.home-bag-controls');
    if (viewport && controls) {
        const syncControls = () => {
            const remaining = viewport.scrollWidth - viewport.clientWidth;
            controls.hidden = remaining < 2;
            controls.firstElementChild.disabled = viewport.scrollLeft < 1;
            controls.lastElementChild.disabled = viewport.scrollLeft >= remaining - 1;
        };
        controls.addEventListener('click', event => {
            const step = Number(event.target.closest('button')?.dataset.step);
            const first = viewport.querySelector('.featured-paper-bags-slide');
            if (!first || !step) return;
            const gap = parseFloat(getComputedStyle(first.parentElement).columnGap) || 0;
            viewport.scrollBy({
                left: step * (viewport.clientWidth + gap),
                behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'
            });
        });
        viewport.addEventListener('scroll', syncControls, { passive: true });
        window.addEventListener('resize', syncControls);
        syncControls();
    }
})();
