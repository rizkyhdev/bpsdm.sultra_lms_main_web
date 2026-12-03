import { gsap } from "gsap";




function animateNavbar() {
    gsap.from(".logo-navbar", {
        duration: 1.5,
        x: -200,
        opacity: 0,
        rotation: -15,
        ease: "bounce.out",
        stagger: 0.2
    });

    // Hover effect untuk logo-navbar
    document.querySelectorAll(".logo-navbar").forEach(logo => {
        logo.addEventListener("mouseenter", () => {
            gsap.to(logo, { scale: 1.1, rotation: 5, duration: 0.3, ease: "power1.out" });
        });
        logo.addEventListener("mouseleave", () => {
            gsap.to(logo, { scale: 1, rotation: 0, duration: 0.3, ease: "power1.out" });
        });
    });
}



function animatePelatihanCards() {
    gsap.killTweensOf(".cardCalendar");
    gsap.set(".cardCalendar", { clearProps: "all" });
    gsap.from(".cardCalendar", {
        opacity: 0,
        y: 40,
        duration: 0.6,
        stagger: 0.1,
        ease: "power2.out"
    });
    // Catatan: dulu ada `ScrollTrigger.refresh()` di sini, padahal plugin
    // ScrollTrigger tidak pernah di-import, sehingga selalu error di console.
}

// File ini adalah ES module (lewat Vite), jadi fungsinya tidak otomatis global.
// Dibuka ke `window` agar bisa dipanggil oleh renderPelatihan() di welcome.blade.php.
// Listener klik tanggal di sini dihapus: kalender sudah memanggil renderPelatihan()
// dari calendar_function.js, sehingga dulu daftar pelatihan dirender 3x per klik.
window.animatePelatihanCards = animatePelatihanCards;
