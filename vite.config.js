import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/css/app.css',
                'resources/js/app.js',
                // Landing page & artikel publik: Bootstrap + AOS + GSAP (tanpa Tailwind)
                'resources/css/landing.css',
                'resources/js/landing.js',
                // Halaman masuk/daftar/lupa password
                'resources/js/auth.js',
                'resources/js/student.js',
                'resources/js/student-calendar.js',
            ],
            refresh: true,
        }),
    ],
    build: {
        rollupOptions: {
          output: {
            manualChunks: undefined,
          },
        },
      },
      base: process.env.NODE_ENV === 'production' ? process.env.APP_URL + '/' : '/',
});
