# RasaRuang — Panduan Backend Step 25–62 (Final)

Pegangan: kerjakan **per step**, jalankan verifikasi, lalu commit. Branch: `feat/backend` (dari `main` setelah PR `chore/sync-full-source` ter-merge).
Zip ini adalah *overlay* di atas proyek Laravel 11/12. Cara cepat tapi tetap bertahap: tiap step di bawah menyebut file yang disalin.

> **Penting & jujur:** seluruh PHP/JS sudah lolos cek sintaks (`php -l`, `node --check`), semua nama rute di view sudah dicocokkan dengan `routes/web.php`,
> dan ada 17 feature test. Tetapi aplikasi **belum pernah dijalankan** (di lingkungan saya tidak ada composer/MySQL).
> Karena itu Step 62 menjalankan `php artisan test` + uji manual. Jika ada error, kirim pesannya — biasanya perbaikan kecil.

## Fase 1 — Fondasi (Step 25–32)
| Step | Kerjakan | Verifikasi | Commit |
|---|---|---|---|
| 25 | `composer create-project laravel/laravel` (bila repo belum Laravel utuh), salin isi overlay ke dalamnya, `composer install`, `npm install`. Isi `.env` dari `.env.example.additions`; buat DB `rasaruang`. | `php artisan about` | `chore(backend): konfigurasi laravel dan mysql` |
| 26 | `database/migrations/*` → `php artisan migrate` | 8 tabel + users(role,is_active) | `feat(db): migration 8 tabel` |
| 27 | `app/Enums/*`, `app/Models/*` | `php artisan tinker` → `App\Models\Menu::count()` | `feat(models): enum dan model eloquent` |
| 28 | `database/seeders/*` → `php artisan migrate:fresh --seed` | login akun demo (`*@rasaruang.test`, password = `SEED_PASSWORD`) | `feat(seed): akun 5 role, kategori, menu, meja` |
| 29 | `app/Http/Middleware/EnsureRole.php`, `SecurityHeaders.php`, **`bootstrap/app.php`** (alias `role`, header keamanan, redirect guest) | `php artisan route:list` tanpa error | `feat(auth): middleware role dan security headers` |
| 30 | `app/Http/Requests/Auth/*`, `app/Http/Controllers/Auth/*`, view `auth/*`, `components/form-field`, `components/navbar`, `resources/js/pages/auth.js` | daftar → login → logout; salah password 6× → terkunci | `feat(auth): login register logout + rate limit` |
| 31 | `routes/web.php` (versi akhir) | tanpa login `/checkout` → `/login`; customer buka `/admin` → 403 | `feat(routes): proteksi rute auth + role` |
| 32 | `app/Providers/AppServiceProvider.php`, `app/View/Composers/RrDataComposer.php` | `/menu` memuat menu dari DB | `feat(data): suntik data menu/meja dari database` |

## Fase 2 — Customer (Step 33–40)
| Step | Kerjakan | Catatan keamanan/logika | Commit |
|---|---|---|---|
| 33 | `resources/js/data/{menus,tables}.js`, `layouts/app.blade.php` (blok JSON), hapus `data/users.js` | JSON disuntik via `@json` (aman dalam `<script>`) | `refactor(js): data menu dari server` |
| 34 | `RasaMatchController`, `Services/RecommendationService.php`, `resources/js/services/rasamatch.js` | validasi budget 1.000–10.000.000, throttle 30/menit | `feat(rasamatch): rekomendasi via ajax json` |
| 35 | `Services/OrderService.php` (bagian `create`) | harga & stok dari DB, `lockForUpdate`, transaksi, kode `RR-YYYYMMDD-NNNN` | `feat(order): pembuatan pesanan transaksional` |
| 36 | `Customer/CheckoutController`, `customer/checkout.blade.php`, `resources/js/pages/checkout.js` | klien hanya kirim `id+qty`; total dihitung server | `feat(checkout): checkout terhubung server` |
| 37 | `Customer/OrderController` (index/show/success), view `orders`, `order-detail`, `order-success`, `partials/*`, `components/status-badge` | pesanan hanya milik sendiri (404 jika bukan) → anti-IDOR | `feat(orders): riwayat dan detail pesanan` |
| 38 | view `order-tracking`, `resources/js/modules/liveRegion.js` | polling 5 detik, berhenti saat tab tersembunyi | `feat(tracking): status pesanan otomatis` |
| 39 | `OrderController@cancel`, `partials/customer-cancel`, `modules/confirmForms.js`, `app.js` | batal hanya saat Pending | `feat(orders): pembatalan oleh customer` |
| 40 | `Customer/ProfileController`, `customer/profile.blade.php` | ganti password wajib password lama, regenerasi sesi | `feat(profile): profil dan ganti password` |

## Fase 3 — Operasional (Step 41–50)
| Step | Kerjakan | Aturan bisnis | Commit |
|---|---|---|---|
| 41 | `OrderService::transition`, `enums/OrderStatus` & `Role::allowedTargets` | state machine + hak per role | `feat(order): state machine status` |
| 42 | stok: `deductStock` saat Confirmed, `restoreStock` saat batal | stok dicek ulang saat konfirmasi (bukan hanya checkout) | `feat(stock): potong dan kembalikan stok` |
| 43 | `recordPayment`, tabel `payments` | tidak bisa selesai sebelum Paid; batal setelah bayar → refund tercatat | `feat(payment): pencatatan pembayaran tunai` |
| 44 | `Cashier/CashierController` + view `cashier/dashboard,orders` | live 5 detik | `feat(cashier): dashboard dan antrean` |
| 45 | `Cashier/OrderActionController`, view `cashier/show` | konfirmasi, bayar, selesai, batal (alasan wajib) | `feat(cashier): aksi pesanan` |
| 46 | Payments, Ready Orders, `cashier/transactions` | | `feat(cashier): pembayaran dan transaksi` |
| 47 | `Kitchen/KitchenController` + view `kitchen/*` | hanya Preparing/Ready | `feat(kitchen): antrean dapur` |
| 48 | `layouts/dashboard.blade.php`, `config/navigation.php`, `components/dashboard/stat-card` | logout POST sungguhan | `refactor(dashboard): layout dan navigasi final` |
| 49 | meja otomatis `occupied` saat dine-in dibuat, `available` saat selesai/batal | | (tercakup Step 35/41) |
| 50 | Tag `v0.5-operational` | | |

## Fase 4 — Manager & Admin (Step 51–58)
| Step | Kerjakan | Commit |
|---|---|---|
| 51 | `Manager/MenuController` + `manager/menus/*` (CRUD, upload gambar: nama dibuat server, hanya jpg/png/webp ≤ 2 MB, soft delete) | `feat(manager): crud menu` |
| 52 | `Staff/CategoryController` + `staff/categories` (dipakai Admin & Manager; hapus ditolak bila dipakai menu) | `feat(category): crud kategori` |
| 53 | `Manager/TableController` + `manager/tables` | `feat(manager): crud meja` |
| 54 | `Staff/OrderMonitorController` + `staff/orders`, `staff/order-show` (filter status/tanggal, Manager bisa koreksi dengan alasan tercatat) | `feat(staff): monitoring pesanan` |
| 55 | `Services/ReportService`, `Staff/ReportController`, `staff/reports` (penjualan hanya pesanan Paid, grafik CSS, menu terlaris, rekap metode) | `feat(report): laporan penjualan` |
| 56 | `Manager/DashboardController` + view | `feat(manager): dashboard` |
| 57 | `Admin/UserController` + `admin/users/*` (tidak bisa menonaktifkan/menghapus diri sendiri; akun ber-riwayat hanya dinonaktifkan; role lewat `Rule::enum`) | `feat(admin): kelola akun` |
| 58 | `Admin/DashboardController`, `admin/dashboard.blade.php`; `resources/sass/app.scss` (tambah pagination & list-group) | `feat(admin): dashboard` |

## Fase 5 — Finalisasi (Step 59–62)
| Step | Kerjakan | Commit |
|---|---|---|
| 59 | `tests/Feature/AccessControlTest.php`, `OrderFlowTest.php` → `php artisan test` (harus hijau) | `test: otorisasi dan alur pesanan` |
| 60 | `npm run build`; ganti `APP_ENV=production`, `APP_DEBUG=false`; `php artisan config:cache route:cache view:cache` | `chore: build produksi` |
| 61 | Uji manual lengkap (di bawah) + screenshot untuk laporan | `docs: checklist uji manual` |
| 62 | `git tag -a v1.0 -m "RasaRuang v1.0"`; `git push origin feat/backend --tags`; buat PR | |

### Alur uji manual (Step 61)
1. Customer: daftar → menu → RasaMatch (budget 20000) → keranjang → checkout dine-in meja A1 → halaman sukses (keranjang kosong) → tracking.
2. Kasir (`kasir@rasaruang.test`): Incoming Orders → Konfirmasi → stok menu berkurang (cek di Manager → Menus).
3. Dapur: Mulai memasak → Tandai siap. Customer melihat status berubah otomatis ≤5 detik.
4. Kasir: Catat pembayaran → Tandai selesai. Meja A1 kembali `available`.
5. Manager: tambah menu, ubah stok, laporan hari ini menampilkan penjualan.
6. Admin: tambah akun kasir, nonaktifkan, coba login (ditolak).
7. Keamanan: customer buka `/admin` → 403; customer A buka `/orders/{id milik B}` → 404.

## File lama yang harus DIHAPUS dari repo sebelum menyalin
```
resources/js/data/users.js
resources/js/pages/{orderSuccess,orderTracking,orderHistory,orderDetail,profile,adminDashboard}.js
resources/js/services/{orderStore,orderDemo,orderActions}.js
resources/js/components/{orderMeta,orderItems,dataTable}.js
resources/js/utils/order.js
```

## Keputusan logika (beda dari master plan, demi konsistensi)
- Stok dikurangi saat **Kasir konfirmasi** (bukan saat checkout) dan dikembalikan bila batal; stok dicek di checkout *dan* di konfirmasi.
- `payments` jadi sumber kebenaran pembayaran; `orders.payment_status` hanya ringkasan.
- Takeaway hanya `cash_on_counter`. Koreksi Manager wajib alasan dan tercatat di `order_status_histories`.
- Keranjang tetap di browser (hanya `id+qty`); harga/stok selalu dihitung ulang server.
