(function () {
    'use strict';

    const gallery = document.querySelector('[data-pizza-gallery]');
    if (!gallery) return;

    const track = gallery.querySelector('[data-pizza-track]');
    const slides = Array.from(gallery.querySelectorAll('[data-pizza-slide]'));
    const controls = gallery.querySelector('[data-pizza-controls]');
    const buttons = Array.from(gallery.querySelectorAll('[data-pizza-select]'));
    if (!track || !controls || slides.length < 2 || buttons.length !== slides.length) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let current = 0;
    let scrollTimer;
    let drag;

    function sync(index) {
        current = Math.max(0, Math.min(index, slides.length - 1));
        buttons.forEach((button, position) => button.setAttribute('aria-pressed', String(position === current)));
        slides.forEach((slide, position) => slide.setAttribute('aria-hidden', String(position !== current)));
    }

    function show(index) {
        clearTimeout(scrollTimer);
        sync(index);
        track.scrollTo({
            left: current * track.clientWidth,
            behavior: reducedMotion.matches ? 'instant' : 'smooth',
        });
    }

    function syncFromScroll() {
        if (track.clientWidth && !drag) sync(Math.round(track.scrollLeft / track.clientWidth));
    }

    controls.hidden = false;
    sync(0);

    buttons.forEach((button, index) => button.addEventListener('click', () => show(index)));
    track.addEventListener('keydown', event => {
        let index;
        if (event.key === 'ArrowRight') index = (current + 1) % slides.length;
        else if (event.key === 'ArrowLeft') index = (current + slides.length - 1) % slides.length;
        else if (event.key === 'Home') index = 0;
        else if (event.key === 'End') index = slides.length - 1;
        else return;

        event.preventDefault();
        show(index);
    });
    track.addEventListener('scroll', () => {
        clearTimeout(scrollTimer);
        scrollTimer = setTimeout(syncFromScroll, 100);
    }, { passive: true });

    track.addEventListener('pointerdown', event => {
        if (event.pointerType !== 'mouse' || event.button !== 0) return;

        drag = { x: event.clientX, left: track.scrollLeft, pointer: event.pointerId };
        track.setPointerCapture(event.pointerId);
        track.classList.add('is-dragging');
    });
    track.addEventListener('pointermove', event => {
        if (!drag || event.pointerId !== drag.pointer) return;
        track.scrollLeft = drag.left + drag.x - event.clientX;
    });

    function finishDrag(event) {
        if (!drag || event.pointerId !== drag.pointer) return;

        const index = Math.round(track.scrollLeft / track.clientWidth);
        drag = null;
        track.classList.remove('is-dragging');
        show(index);
    }

    track.addEventListener('pointerup', finishDrag);
    track.addEventListener('pointercancel', finishDrag);
    track.addEventListener('lostpointercapture', finishDrag);

    if ('ResizeObserver' in window) {
        new ResizeObserver(() => {
            if (!drag) track.scrollTo({ left: current * track.clientWidth, behavior: 'instant' });
        }).observe(track);
    }
}());
