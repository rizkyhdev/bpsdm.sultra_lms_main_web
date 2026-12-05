/**
 * Halaman masuk, daftar, dan lupa/atur ulang password (layouts/auth.blade.php).
 */
import 'bootstrap';
import { gsap } from 'gsap';

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Animasi masuk: kartu lalu isian bertahap.
if (!reduceMotion) {
    gsap.from('.auth-card', { y: 24, autoAlpha: 0, duration: 0.6, ease: 'power3.out' });
    gsap.from('.auth-card [data-anim]', { y: 14, autoAlpha: 0, duration: 0.5, ease: 'power2.out', stagger: 0.06, delay: 0.15 });
    gsap.from('.auth-brand-copy > *', { y: 18, autoAlpha: 0, duration: 0.7, ease: 'power3.out', stagger: 0.1, delay: 0.1 });
    gsap.to('.auth-illustration', { y: -12, duration: 3.2, ease: 'sine.inOut', yoyo: true, repeat: -1 });
}

// Tampilkan / sembunyikan password.
document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    const input = document.getElementById(button.dataset.togglePassword);
    if (!input) return;
    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(show));
        button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        button.querySelector('i')?.classList.replace(show ? 'fa-eye' : 'fa-eye-slash', show ? 'fa-eye-slash' : 'fa-eye');
        input.focus();
    });
});

// NIP: hanya angka, maksimal 18 digit, dengan penghitung.
const nip = document.querySelector('[data-nip]');
const nipCounter = document.querySelector('[data-nip-counter]');
if (nip) {
    const updateNip = () => {
        const digits = nip.value.replace(/\D/g, '').slice(0, 18);
        if (nip.value !== digits) nip.value = digits;
        if (nipCounter) {
            nipCounter.textContent = `${digits.length}/18 digit`;
            nipCounter.classList.toggle('text-success', digits.length === 18);
        }
    };
    // Tempel "19900101 202001 1 001" tetap diterima: spasi dibuang sebelum batas 18 digit.
    nip.addEventListener('paste', (event) => {
        event.preventDefault();
        const text = (event.clipboardData || window.clipboardData).getData('text');
        nip.value = text.replace(/\D/g, '').slice(0, 18);
        updateNip();
    });
    nip.removeAttribute('maxlength');
    nip.addEventListener('input', updateNip);
    updateNip();
}

// Meter kekuatan password (panduan saja; aturan sebenarnya dicek di server).
const source = document.querySelector('[data-strength-source]');
const bar = document.querySelector('[data-strength-bar]');
const text = document.querySelector('[data-strength-text]');
if (source && bar && text) {
    const levels = [
        { width: '0%', color: 'transparent', label: 'Minimal 8 karakter, berisi huruf dan angka.', cls: 'text-muted' },
        { width: '33%', color: '#c0392b', label: 'Lemah: tambahkan huruf, angka, dan minimal 8 karakter.', cls: 'text-danger' },
        { width: '66%', color: '#c79730', label: 'Cukup: memenuhi syarat. Tambah panjang atau simbol agar lebih kuat.', cls: 'text-warning-emphasis' },
        { width: '100%', color: '#2e9a63', label: 'Kuat.', cls: 'text-success' },
    ];
    const score = (pw) => {
        if (!pw) return 0;
        const ok = pw.length >= 8 && /[a-z]/i.test(pw) && /\d/.test(pw);
        if (!ok) return 1;
        return pw.length >= 12 || /[^a-z0-9]/i.test(pw) ? 3 : 2;
    };
    const update = () => {
        const pw = source.value;
        const level = levels[score(pw)];
        bar.style.width = level.width;
        bar.style.backgroundColor = level.color;
        let label = level.label;
        if (level === levels[1]) {
            const kurang = [];
            if (pw.length < 8) kurang.push(`${8 - pw.length} karakter lagi`);
            if (!/[a-z]/i.test(pw)) kurang.push('huruf');
            if (!/\d/.test(pw)) kurang.push('angka');
            label = `Lemah: tambahkan ${kurang.join(', ')}.`;
        }
        text.textContent = label;
        text.className = `form-text ${level.cls}`;
    };
    source.addEventListener('input', update);
    update();
}

// Konfirmasi password: beri tahu langsung bila belum sama.
document.querySelectorAll('[data-confirm-of]').forEach((confirm) => {
    const original = document.getElementById(confirm.dataset.confirmOf);
    const status = confirm.closest('div[class*="col"], .mb-4, .mb-3')?.querySelector('[data-confirm-status]');
    if (!original || !status) return;
    const update = () => {
        if (!confirm.value) { status.textContent = ''; return; }
        const same = confirm.value === original.value;
        status.textContent = same ? 'Password sama.' : 'Password belum sama.';
        status.className = `form-text ${same ? 'text-success' : 'text-danger'}`;
    };
    confirm.addEventListener('input', update);
    original.addEventListener('input', update);
});

// Cegah kirim dua kali: tombol menampilkan spinner.
document.querySelectorAll('[data-auth-form]').forEach((form) => {
    form.addEventListener('submit', () => {
        const button = form.querySelector('[data-submit]');
        if (!button) return;
        button.disabled = true;
        button.querySelector('.spinner-border')?.classList.remove('d-none');
    });
});
