import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import intersect from '@alpinejs/intersect';

Alpine.plugin(collapse);
Alpine.plugin(intersect);

/**
 * Slider hero beranda: otomatis berganti, bisa digeser di layar sentuh.
 */
Alpine.data('heroSlider', (count = 1, interval = 6000) => ({
    active: 0,
    count,
    timer: null,
    touchX: null,
    init() {
        this.play();
    },
    play() {
        if (this.count < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        clearInterval(this.timer);
        this.timer = setInterval(() => this.next(), interval);
    },
    go(i) {
        this.active = (i + this.count) % this.count;
        this.play();
    },
    next() { this.go(this.active + 1); },
    prev() { this.go(this.active - 1); },
    touchStart(e) { this.touchX = e.touches[0].clientX; },
    touchEnd(e) {
        if (this.touchX === null) return;
        const dx = e.changedTouches[0].clientX - this.touchX;
        if (Math.abs(dx) > 50) dx < 0 ? this.next() : this.prev();
        this.touchX = null;
    },
}));

/**
 * Lightbox galeri foto dengan navigasi keyboard.
 */
Alpine.data('lightbox', (images = []) => ({
    images,
    open: false,
    index: 0,
    show(i) {
        this.index = i;
        this.open = true;
        document.body.classList.add('overflow-hidden');
    },
    close() {
        this.open = false;
        document.body.classList.remove('overflow-hidden');
    },
    next() { this.index = (this.index + 1) % this.images.length; },
    prev() { this.index = (this.index - 1 + this.images.length) % this.images.length; },
    get current() { return this.images[this.index] || {}; },
}));

/**
 * Animasi angka statistik saat terlihat di layar.
 */
Alpine.data('counter', (target = 0) => ({
    value: 0,
    target: Number(target) || 0,
    started: false,
    start() {
        if (this.started) return;
        this.started = true;
        const duration = 1400;
        const begin = performance.now();
        const step = (now) => {
            const p = Math.min((now - begin) / duration, 1);
            this.value = Math.round(this.target * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    },
    get formatted() { return this.value.toLocaleString('id-ID'); },
}));

window.Alpine = Alpine;
Alpine.start();
