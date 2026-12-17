/**
 * Landing page & halaman artikel publik Jalur ASN.
 * Komponen: Bootstrap 5 (navbar), AOS (animasi scroll), GSAP + ScrollTrigger.
 */
import { Collapse } from 'bootstrap';
import AOS from 'aos';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import './calendar_function';

gsap.registerPlugin(ScrollTrigger);

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// ---------------------------------------------------------------------------
// Animasi muncul saat di-scroll (atribut data-aos di Blade)
// ---------------------------------------------------------------------------
AOS.init({
    once: true,
    duration: 700,
    easing: 'ease-out-cubic',
    offset: 60,
    disable: reduceMotion,
});

// ---------------------------------------------------------------------------
// Navbar: bayangan saat di-scroll, sembunyi saat scroll ke bawah, muncul saat ke atas
// ---------------------------------------------------------------------------
const nav = document.querySelector('.site-nav');
if (nav) {
    let lastY = window.scrollY;
    const menu = nav.querySelector('.navbar-collapse');

    const onScroll = () => {
        const y = window.scrollY;
        nav.classList.toggle('is-scrolled', y > 12);
        const menuOpen = menu?.classList.contains('show') || menu?.classList.contains('collapsing');
        const goingDown = y > lastY + 4;
        const goingUp = y < lastY - 4;
        if (!menuOpen && goingDown && y > 160) nav.classList.add('nav-hidden');
        if (goingUp || y <= 160 || menuOpen) nav.classList.remove('nav-hidden');
        if (goingDown || goingUp) lastY = y;
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Tutup menu HP setelah memilih tautan section di halaman yang sama.
    nav.querySelectorAll('.navbar-collapse .nav-link').forEach((link) => {
        link.addEventListener('click', () => {
            if (menu?.classList.contains('show')) Collapse.getOrCreateInstance(menu).hide();
        });
    });

    // ScrollSpy: tandai menu sesuai section yang sedang dilihat (hanya di beranda).
    const links = [...nav.querySelectorAll('.nav-link[data-section]')];
    const sections = links
        .map((link) => document.getElementById(link.dataset.section))
        .filter(Boolean);
    if (sections.length && document.querySelector('[data-hero]')) {
        const setActive = (id) => {
            links.forEach((link) => {
                const active = link.dataset.section === id;
                link.classList.toggle('active', active);
                if (active) link.setAttribute('aria-current', 'true');
                else link.removeAttribute('aria-current');
            });
        };
        const spy = () => {
            const line = window.innerHeight * 0.35;
            let current = 'beranda';
            sections.forEach((section) => {
                if (section.getBoundingClientRect().top <= line) current = section.id;
            });
            setActive(current);
        };
        spy();
        window.addEventListener('scroll', spy, { passive: true });
    }
}

// ---------------------------------------------------------------------------
// Bilah progres baca (atas) & tombol kembali ke atas dengan cincin progres
// ---------------------------------------------------------------------------
const progressBar = document.querySelector('.scroll-progress span');
const backToTop = document.querySelector('.back-to-top');
const ring = backToTop?.querySelector('.ring-progress');
const RING_LENGTH = 131.95; // 2 x pi x r (r = 21)
const updateProgress = () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    const ratio = max > 0 ? Math.min(window.scrollY / max, 1) : 0;
    if (progressBar) progressBar.style.transform = `scaleX(${ratio})`;
    if (ring) ring.style.strokeDashoffset = String(RING_LENGTH * (1 - ratio));
    backToTop?.classList.toggle('is-visible', window.scrollY > 600);
};
updateProgress();
window.addEventListener('scroll', updateProgress, { passive: true });
window.addEventListener('resize', updateProgress);
backToTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));

// ---------------------------------------------------------------------------
// Hero gaya jabarprov.go.id: pesan & kotak cari tetap, foto latar bergantian
// (crossfade + zoom pelan), keterangan foto, titik pilihan, dan tombol jeda.
// ---------------------------------------------------------------------------
const heroSection = document.querySelector('[data-hero]');
if (heroSection) {
    const slides = [...heroSection.querySelectorAll('.hero-slide')];
    const dots = [...heroSection.querySelectorAll('[data-hero-dot]')];
    const caption = heroSection.querySelector('[data-hero-caption]');
    const pauseBtn = heroSection.querySelector('[data-hero-pause]');
    const interval = Number(heroSection.dataset.interval) || 6500;
    heroSection.style.setProperty('--hero-interval', `${interval}ms`);

    let current = 0;
    let timer = null;
    // Gerak dikurangi: foto tidak berganti sendiri, tetapi tetap bisa dipilih.
    let paused = reduceMotion;

    if (!reduceMotion) {
        gsap.fromTo(
            heroSection.querySelectorAll('[data-hero-anim]'),
            { y: 28, autoAlpha: 0 },
            { y: 0, autoAlpha: 1, duration: 0.8, ease: 'power3.out', stagger: 0.1 },
        );
    }

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
        dots.forEach((dot, i) => {
            const active = i === current;
            dot.classList.toggle('is-active', active);
            if (active) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
            // Ulang animasi bilah progres pada titik aktif.
            const bar = dot.querySelector('span');
            if (bar) { bar.style.animation = 'none'; void bar.offsetWidth; bar.style.animation = ''; }
        });
        if (caption) caption.textContent = dots[current]?.dataset.caption ?? '';
    };

    const stop = () => { clearInterval(timer); timer = null; };
    const start = () => {
        stop();
        if (!paused && slides.length > 1) timer = setInterval(() => show(current + 1), interval);
    };
    const setPaused = (value) => {
        paused = value;
        heroSection.classList.toggle('is-paused', paused);
        pauseBtn?.setAttribute('aria-pressed', String(paused));
        pauseBtn?.setAttribute('aria-label', paused ? 'Lanjutkan pergantian foto' : 'Jeda pergantian foto');
        pauseBtn?.querySelector('i')?.classList.replace(paused ? 'fa-pause' : 'fa-play', paused ? 'fa-play' : 'fa-pause');
        if (!paused) show(current);
        start();
    };

    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); start(); }));
    pauseBtn?.addEventListener('click', () => setPaused(!paused));

    // Berhenti sementara saat tab tidak terlihat, agar tidak "melompat" ketika kembali.
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));

    setPaused(paused);
}

// ---------------------------------------------------------------------------
// Video profil: iframe YouTube baru dimuat saat modal dibuka
// ---------------------------------------------------------------------------
const videoModal = document.getElementById('videoModal');
if (videoModal) {
    const iframe = videoModal.querySelector('iframe');
    videoModal.addEventListener('show.bs.modal', (event) => {
        const id = event.relatedTarget?.dataset.videoId;
        if (id) iframe.src = `https://www.youtube-nocookie.com/embed/${id}?autoplay=1&rel=0`;
    });
    videoModal.addEventListener('hidden.bs.modal', () => { iframe.src = ''; });
}

// ---------------------------------------------------------------------------
// Panduan: garis timeline tergambar mengikuti scroll; langkah menyala saat dilewati
// ---------------------------------------------------------------------------
const timeline = document.querySelector('.timeline');
if (timeline) {
    const items = timeline.querySelectorAll('.timeline-item');
    const line = timeline.querySelector('.timeline-progress');
    if (reduceMotion) {
        gsap.set(line, { scaleY: 1 });
        items.forEach((item) => item.classList.add('is-active'));
    } else {
        gsap.to(line, {
            scaleY: 1,
            ease: 'none',
            scrollTrigger: { trigger: timeline, start: 'top 65%', end: 'bottom 65%', scrub: 0.6 },
        });
        items.forEach((item) => {
            ScrollTrigger.create({
                trigger: item,
                start: 'top 65%',
                onEnter: () => item.classList.add('is-active'),
                onLeaveBack: () => item.classList.remove('is-active'),
            });
        });
    }

    const figure = document.querySelector('.guide-figure');
    if (figure && !reduceMotion) {
        gsap.to(figure, { y: -14, duration: 3.2, ease: 'sine.inOut', yoyo: true, repeat: -1 });
    }
}

// ---------------------------------------------------------------------------
// Simulasi: contoh layar CAT bergerak (memilih jawaban, timer berjalan) saat terlihat
// ---------------------------------------------------------------------------
const cat = document.querySelector('.cat-mockup');
if (cat && !reduceMotion) {
    const options = [...cat.querySelectorAll('[data-cat-option]')];
    const correct = cat.querySelector('[data-cat-option][data-correct]');
    const numberEl = cat.querySelector('[data-cat-number]');
    const timerEl = cat.querySelector('[data-cat-timer]');
    const progressEl = cat.querySelector('[data-cat-progress]');
    const grid = [...cat.querySelectorAll('.cat-grid span')];
    let nomor = 12;
    let sisaDetik = 29 * 60 + 58;

    const hover = (el) => () => {
        options.forEach((o) => o.classList.toggle('is-hover', o === el));
    };
    const pilih = () => {
        options.forEach((o) => o.classList.remove('is-hover'));
        correct.classList.add('is-selected');
        gsap.fromTo(correct, { scale: 0.97 }, { scale: 1, duration: 0.4, ease: 'back.out(3)' });
        const current = grid[nomor - 1];
        current?.classList.remove('current');
        current?.classList.add('done');
    };
    const soalBerikutnya = () => {
        options.forEach((o) => o.classList.remove('is-selected', 'is-hover'));
        nomor = nomor >= 20 ? 1 : nomor + 1;
        if (nomor === 1) grid.forEach((g) => g.classList.remove('done', 'current'));
        grid[nomor - 1]?.classList.add('current');
        numberEl.textContent = String(nomor);
        cat.querySelector('.cat-label').textContent = `Soal ${nomor}`;
        progressEl.style.width = `${Math.round((nomor / 50) * 100)}%`;
        gsap.fromTo(cat.querySelector('.cat-question'), { autoAlpha: 0, x: 24 }, { autoAlpha: 1, x: 0, duration: 0.45, ease: 'power2.out' });
    };

    const loop = gsap.timeline({ repeat: -1, paused: true, defaults: { duration: 0.01 } })
        .call(hover(options[0]), null, 0.6)
        .call(hover(options[2]), null, 1.3)
        .call(hover(correct), null, 2.0)
        .call(pilih, null, 2.6)
        .call(soalBerikutnya, null, 4.4)
        .to({}, { duration: 0.6 }, 4.4);

    const tick = () => {
        sisaDetik = sisaDetik > 0 ? sisaDetik - 1 : 29 * 60 + 58;
        const m = String(Math.floor(sisaDetik / 60)).padStart(2, '0');
        const d = String(sisaDetik % 60).padStart(2, '0');
        timerEl.textContent = `${m}:${d}`;
        timerEl.parentElement.classList.toggle('is-low', sisaDetik < 5 * 60);
    };
    let timerId = null;
    ScrollTrigger.create({
        trigger: cat,
        start: 'top 85%',
        end: 'bottom 10%',
        onToggle: (self) => {
            if (self.isActive) {
                loop.play();
                timerId ??= setInterval(tick, 1000);
            } else {
                loop.pause();
                clearInterval(timerId);
                timerId = null;
            }
        },
    });
}

// ---------------------------------------------------------------------------
// Kalender: tanggal bergeser masuk saat bulan diganti
// ---------------------------------------------------------------------------
document.getElementById('calendar')?.addEventListener('calendar:render', (event) => {
    if (reduceMotion) return;
    const arah = event.detail?.direction ?? 0;
    gsap.fromTo(
        '#calendar tbody',
        { x: arah * 24, autoAlpha: 0 },
        { x: 0, autoAlpha: 1, duration: 0.35, ease: 'power2.out' },
    );
    gsap.fromTo('.wrap-header .head-month', { y: 8, autoAlpha: 0 }, { y: 0, autoAlpha: 1, duration: 0.3 });
});

// ---------------------------------------------------------------------------
// Angka statistik menghitung naik saat terlihat
// ---------------------------------------------------------------------------
document.querySelectorAll('[data-count-to]').forEach((el) => {
    const target = Number(el.dataset.countTo) || 0;
    const format = (n) => Math.round(n).toLocaleString('id-ID');
    if (reduceMotion || target === 0) {
        el.textContent = format(target);
        return;
    }
    const counter = { value: 0 };
    el.textContent = '0';
    gsap.to(counter, {
        value: target,
        duration: 1.6,
        ease: 'power2.out',
        scrollTrigger: { trigger: el, start: 'top 90%', once: true },
        onUpdate: () => (el.textContent = format(counter.value)),
    });
});

// ---------------------------------------------------------------------------
// Kartu pelatihan di kalender (dipanggil dari renderPelatihan() di welcome.blade.php)
// ---------------------------------------------------------------------------
window.animatePelatihanCards = function animatePelatihanCards() {
    if (reduceMotion) return;
    gsap.fromTo(
        '#pelatihan-list .cardCalendar',
        { y: 30, autoAlpha: 0 },
        { y: 0, autoAlpha: 1, duration: 0.6, ease: 'power2.out', stagger: 0.08 },
    );
};
