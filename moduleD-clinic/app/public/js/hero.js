'use strict';
(function () {
    const slider = document.querySelector('.hero-slider');
    if (!slider) return;

    const slides = [...slider.querySelectorAll('.slide')];
    const dots = [...slider.querySelectorAll('.slide-dot')];
    const prev = slider.querySelector('.slide-arrow.prev');
    const next = slider.querySelector('.slide-arrow.next');

    if (slides.length < 2) {
        if (prev) prev.hidden = true;
        if (next) next.hidden = true;
        return;
    }

    let idx = 0;
    const INTERVAL = 5000;
    let timer = null;

    function show(i) {
        idx = (i + slides.length) % slides.length;
        slides.forEach((s, n) => s.classList.toggle('active', n === idx));
        dots.forEach((d, n) => d.classList.toggle('active', n === idx));
    }

    function start() {
        stop();
        timer = setInterval(() => show(idx + 1), INTERVAL);
    }
    function stop() {
        if (timer) { clearInterval(timer); timer = null; }
    }

    prev && prev.addEventListener('click', () => { show(idx - 1); start(); });
    next && next.addEventListener('click', () => { show(idx + 1); start(); });
    dots.forEach((d, n) => d.addEventListener('click', () => { show(n); start(); }));

    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);

    // Пауза, если вкладка скрыта
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) stop(); else start();
    });

    // Свайпы
    let touchX = null;
    slider.addEventListener('touchstart', e => { touchX = e.touches[0].clientX; }, { passive: true });
    slider.addEventListener('touchend', e => {
        if (touchX === null) return;
        const dx = e.changedTouches[0].clientX - touchX;
        if (Math.abs(dx) > 40) { show(idx + (dx < 0 ? 1 : -1)); start(); }
        touchX = null;
    }, { passive: true });

    start();
})();
