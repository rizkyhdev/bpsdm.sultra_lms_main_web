/**
 * Landing page & halaman artikel publik Jalur ASN.
 * Komponen: Bootstrap 5 (navbar, carousel), AOS (animasi scroll), GSAP + ScrollTrigger.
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
// Navbar: bayangan saat halaman di-scroll
// ---------------------------------------------------------------------------
const nav = document.querySelector('.site-nav');
if (nav) {
    const onScroll = () => nav.classList.toggle('is-scrolled', window.scrollY > 12);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Tutup menu HP setelah memilih tautan di halaman yang sama.
    nav.querySelectorAll('.navbar-collapse .nav-link[href^="#"], .navbar-collapse .nav-link[href*="/#"]').forEach((link) => {
        link.addEventListener('click', () => {
            const collapse = nav.querySelector('.navbar-collapse.show');
            if (collapse) Collapse.getOrCreateInstance(collapse).hide();
        });
    });
}

// ---------------------------------------------------------------------------
// Hero: teks masuk bertahap pada slide aktif & setiap kali slide berganti
// ---------------------------------------------------------------------------
function animateHero(slide) {
    if (reduceMotion || !slide) return;
    const items = slide.querySelectorAll('[data-hero-anim]');
    gsap.killTweensOf(items);
    gsap.fromTo(
        items,
        { y: 28, autoAlpha: 0 },
        { y: 0, autoAlpha: 1, duration: 0.8, ease: 'power3.out', stagger: 0.12 },
    );
    const bg = slide.querySelector('.hero-bg');
    if (bg) gsap.fromTo(bg, { scale: 1.12 }, { scale: 1.04, duration: 6, ease: 'power1.out' });
}

const hero = document.getElementById('heroCarousel');
if (hero) {
    animateHero(hero.querySelector('.carousel-item.active'));
    hero.addEventListener('slide.bs.carousel', (event) => animateHero(event.relatedTarget));
}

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
