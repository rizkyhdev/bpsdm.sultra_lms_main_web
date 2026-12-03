import './bootstrap';
import './preload.js';
import './calendar_function.js';
import './carousel_animation.js';
import './gsap_animation.js';

// Animate.CSS
import 'animate.css';

// AOS
import AOS from 'aos';
import 'aos/dist/aos.css'; 
// ..
AOS.init();

// Splitting JS
import "splitting/dist/splitting.css";
import "splitting/dist/splitting-cells.css";
import Splitting from "splitting";

Splitting();

// Swiper. JS
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';
const artikelSwiperEl = document.querySelector(".mySwiper");

// app.js dimuat di semua halaman; slider artikel hanya ada di landing page.
if (artikelSwiperEl) {
    const jumlahSlide = artikelSwiperEl.querySelectorAll(".swiper-slide").length;

    new Swiper(artikelSwiperEl, {
        slidesPerView: 1,
        spaceBetween: 24,
        // `loop: true` butuh slide lebih banyak dari slidesPerView. Dengan hanya
        // 3 artikel loop jadi rusak, jadi dipakai `rewind` (kembali ke awal).
        rewind: true,
        watchSlidesProgress: true,
        // Sebelumnya selalu 3 kartu per layar, termasuk di HP (kartu jadi terjepit).
        breakpoints: {
            768: { slidesPerView: Math.min(2, jumlahSlide) },
            1200: { slidesPerView: Math.min(3, jumlahSlide) },
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        // Catatan: handler `init` lama memindahkan `.swiper-pagination` dari dalam
        // slider, padahal elemen itu memang sudah di luar slider di HTML, sehingga
        // `appendChild(null)` melempar error. Efek blur/scale antarslide juga dihapus
        // karena membuat kartu di samping tidak terbaca.
    });
}
