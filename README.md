# RasaRuang — Restaurant Ordering & Management System

Aplikasi pemesanan makanan dan manajemen operasional restoran (Laravel + Blade + Bootstrap 5 + Vite).
Sistem Informasi Manajemen Restoran Berbasis Web dengan RasaMatch (rekomendasi menu berdasarkan budget).

## Menjalankan project
```bash
composer install
npm install
cp .env.example .env        # lalu isi APP_KEY, DB, dan SEED_PASSWORD untuk akun demo
php artisan key:generate
php artisan migrate
php artisan db:seed         # akun demo hanya dibuat jika SEED_PASSWORD terisi
npm run dev                 # terminal 1
php artisan serve           # terminal 2 -> http://127.0.0.1:8000
php artisan test
npm run test:e2e             # e2e browser test (butuh DB ter-seed, Chromium diunduh otomatis saat pertama)
```

Akun demo (password = `SEED_PASSWORD`): admin@ / manager@ / kasir@ / dapur@ / customer@ `rasaruang.test`.
Gambar: letakkan `hero.jpg` di `public/assets/img/` dan foto menu di `public/assets/img/menu/` (fallback `placeholder.svg`).

Panduan integrasi per step: `BACKEND_STEP_25-62.md`. Variabel tambahan `.env`: `.env.example.additions`.

## Progres
- [x] Design system (SCSS tokens, komponen dasar)
- [x] Layout, navbar, footer
- [x] Homepage
- [x] Menu Catalog (search + filter)
- [x] Menu Detail
- [x] RasaMatch (ajax JSON dari server)
- [x] Login / Register / Logout (rate limit, akun nonaktif ditolak)
- [x] Shopping Cart
- [x] Checkout (dine-in / takeaway, harga & stok dihitung server)
- [x] Order Success / Tracking / History / Cancel
- [x] Customer Profile
- [x] Internal dashboards (Admin, Manager, Cashier, Kitchen)

## Keamanan
CSRF di semua form, Blade `{{ }}` (escape), `textContent` di JS, password bcrypt (maks 72), rate limit login,
RBAC middleware `role:`, kepemilikan pesanan dicek server, harga/stok dihitung server, upload gambar divalidasi,
header keamanan (`SecurityHeaders`), seed akun demo dimatikan di production.
