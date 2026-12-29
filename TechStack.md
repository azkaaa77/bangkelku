# Tech Stack Final: Bengkel Motor & Katalog Sparepart

* **Referensi Dokumen:** `PRD.md` v2.0 (Final MVP) & `design.md`
* **Pola Arsitektur:** Server-Driven SPA-like Monolith (Tanpa *full page reload* untuk katalog, filter, keranjang, dan ulasan)

## 1. Ringkasan Arsitektur

Aplikasi dibangun menggunakan **Laravel 13** dan **Livewire 3** sebagai tulang punggung utama agar seluruh fitur CRUD admin, filter kategori, keranjang belanja, *submit* ulasan, dan navigasi berjalan mulus seperti SPA tanpa perlu mengelola dua repositori terpisah. Interaksi mikro di sisi klien (modal/bottom sheet, toast, swipe-to-dismiss, animasi navigasi) ditangani oleh **Alpine.js**, **Lenis**, dan **Motion / GSAP**.

## 2. Backend & Database

| Layer | Teknologi | Peran di PRD |
| :--- | :--- | :--- |
| **Framework** | **Laravel 13** (PHP 8.3/8.4, *strict typing*) | Routing, *Form Requests*, *Resource Controllers*, *RBAC* (`admin`, `kasir`, `mekanik`, `customer`), *rate limiting* pencarian invoice. |
| **Konsistensi Data** | **DB Transactions + Eloquent Observers** | Pengurangan stok *sparepart* secara atomik (cegah stok minus / *race condition*), *low stock alert*, dan *audit log* perubahan stok. |
| **Auth & Session** | **Laravel Breeze / Fortify** | Wajib login sebelum *checkout* & tulis ulasan; data profil/kendaraan otomatis mengisi form *checkout*; keranjang tamu tersimpan di *session/localStorage* lalu tersinkron setelah login. |
| **Database** | **PostgreSQL** atau **MySQL / MariaDB** | Relasi `users`, `products`, `categories`, `service_packages`, `mechanics`, `services`, `reviews`, `transactions`, `transaction_items`, dan `invoice_timelines` dengan *index* unik pada `invoice_code`. |
| **Storage Media** | **Laravel Filesystem** (Local / S3 / Supabase Storage) | Foto *sparepart*, bukti pembayaran manual/QRIS statis, dan avatar pengguna. |
| **WA Generator** | **Dedicated Service (`WhatsAppOrderService`)** | Menyusun format pesan pesanan/booking terstruktur + `urlencode` ke `https://wa.me/...` + *fallback* teks untuk disalin manual. |

## 3. Frontend, Styling & Motion (14 Ketentuan PRD)

| Layer | Teknologi | Peran di PRD |
| :--- | :--- | :--- |
| **Build Tool** | **Vite** | *Bundle* CSS/JS cepat, *hot reload*, dan integrasi aset Laravel. |
| **CSS Framework** | **Tailwind CSS 4** (`@import "tailwindcss";` & `@theme`) | Mengimplementasikan token warna, tipografi, dan gaya permukaan dari `design.md`. |
| **Reaktivitas Tanpa Refresh** | **Livewire 3** (`wire:navigate`, *reactive cart & filter*) | Perpindahan menu, filter kategori, pencarian produk, tambah/hapus keranjang, dan pengiriman ulasan tanpa *full page reload*. |
| **Interaksi Adaptif Lokal** | **Alpine.js** | *Smart hide sticky header*, *Bottom Nav / Floating Pill*, *Bottom Sheet (mobile) → Modal/Drawer (desktop)*, *toast swipe-to-dismiss*, *pull-to-refresh* / tombol refresh desktop, dan *copy* pesan WA. |
| **Smooth Scroll** | **Lenis** | *Lerp smooth scroll* global yang sinkron dengan `position: sticky`, *anchor link*, sentuhan mobile, dan otomatis nonaktif saat `prefers-reduced-motion`. |
| **Animasi & Parallax** | **Motion** + **GSAP ScrollTrigger** *(opsional)* | *Staggered hero reveal*, *3-layer parallax*, *micro-interactions* (`y: -4px`, `scale: 0.97`), *shared layout indicator* (`layoutId`), dan *pinned showcase* (diubah vertikal di `< 768px`). |
| **Ikon & Chart** | **Lucide Icons** / **Heroicons** + **Chart.js** *(opsional)* | Ikonografi antarmuka dan grafik ringkasan omzet/servis di dashboard admin. |

## 4. Integrasi Pembayaran (Bertahap)

* **Fase 1 (Aktif):** *Checkout* simpan order (`status: pending_wa`) → buat `invoice_code` unik → *redirect* otomatis ke `wa.me` berisi rincian pesanan + halaman konfirmasi invoice (tombol kirim manual, salin pesan, dan info QRIS statis/manual).
* **Fase 2 (Rencana):** Integrasi **Midtrans** atau **Xendit** (QRIS dinamis/VA) + *webhook controller* idempoten dengan verifikasi *signature* untuk sinkronisasi otomatis ke status `paid`.

## 5. Arsitektur Keamanan Tingkat Tinggi (Hardened Security)

| Area Keamanan | Implementasi Teknis (Laravel 13) | Perlindungan Terhadap |
| :--- | :--- | :--- |
| **Autentikasi & RBAC** | *Laravel Policies & Gates* pada setiap *route/action* Livewire; `2FA (TOTP)` wajib untuk akun `admin` via Fortify; *session regeneration* & `HttpOnly`, `Secure`, `SameSite=Lax` cookies. | *Privilege escalation*, *session hijacking*, akses ilegal ke dashboard/CRUD. |
| **Integritas Transaksi & Harga** | **Server-side Price Calculation** (abaikan harga/total dari *client/request*); `DB::transaction` + `lockForUpdate()` saat potong stok; *Mass Assignment Protection* (`$fillable` ketat). | Manipulasi harga/diskon di *inspect element*, *race condition*, stok minus. |
| **Proteksi Pelacakan Invoice (`/track`)** | Gunakan `invoice_code` acak non-berurutan (mis. `INV-8F4K-92QX`) + *rate limiting* ketat (`throttle:10,1`); *masking* data pribadi (nama/no. HP) di halaman publik. | *IDOR / enumeration* nomor invoice dan kebocoran data pelanggan. |
| **Input, XSS & SQL Injection** | Validasi ketat *Form Request* & Livewire rules; **100% Eloquent/Query Builder** (*parameterized queries*); sanitasi teks ulasan & `urlencode` ketat sebelum masuk ke tautan `wa.me`. | *SQL Injection*, *Stored/Reflected XSS*, injeksi tautan berbahaya pada *redirect* WA. |
| **Keamanan Upload File** | Validasi *MIME type* & ekstensi asli (hanya `jpg`, `png`, `webp`), batas ukuran file, *rename* otomatis dengan UUID, dan nonaktifkan eksekusi skrip di folder publik/storage. | *Remote Code Execution (RCE)* via upload file berbahaya. |
| **Header HTTP & Anti-Bot** | *Security Headers Middleware* (`Content-Security-Policy`, `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `HSTS`); **Cloudflare Turnstile / reCAPTCHA** pada register, login, dan submit ulasan; CSRF aktif penuh. | *Clickjacking*, *brute-force*, *spam* ulasan/order palsu, *MIME sniffing*. |
| **Audit Trail & Secrets** | Tabel `audit_logs` (*immutable*) untuk mencatat siapa mengubah stok, harga, dan status servis; seluruh API key/kredensial hanya di `.env` (dilarang *commit*); `APP_DEBUG=false` di produksi. | Kecurangan internal (*fraud*), kebocoran kredensial, dan *debug exposure*. |
| **Backup & Monitoring** | *Automated encrypted daily backup* database (off-site) + logging error terpusat (Sentry/Flare) tanpa mencatat *password*/token sensitif. | Kehilangan data akibat serangan *ransomware* atau kegagalan server. |

## 6. Kualitas Kode, Performa & Deployment

* **Performa & Aksesibilitas:** Target `60fps` dengan properti GPU-friendly (`transform`, `opacity`, `clip-path`), dimensi *skeleton loading* identik (`CLS = 0`), dukungan `prefers-reduced-motion`, dan *input agnostic* (sentuh + mouse/keyboard).
* **Testing:** **Pest** atau **PHPUnit** (pengujian *stock rollback*, *auth guard* pada *checkout*/ulasan, *RBAC policy*, anti-manipulasi harga, dan pencarian ID Invoice).
* **Deployment:** VPS (Nginx + PHP-FPM + Firewall UFW + Fail2ban + Supervisor/Queue) atau *managed PaaS* dengan **HTTPS (TLS 1.3)** wajib.

## 7. Urutan Setup Cepat (CLI)

1. Inisialisasi proyek **Laravel 13** lalu atur koneksi database, `APP_DEBUG=false` (produksi), dan nomor WhatsApp admin di `.env`.
2. Pasang **Tailwind CSS 4** via Vite dan salin variabel `@theme` dari `design.md` ke `resources/css/app.css`.
3. Pasang **Livewire 3**, **Alpine.js**, **Lenis**, dan **Motion** (serta **GSAP** bila mengaktifkan *pinned showcase*).
4. Terapkan *Security Headers Middleware*, *Rate Limiter*, *RBAC Policies*, `lockForUpdate()`, dan *migrations* lengkap (`audit_logs` + *unique non-sequential `invoice_code`*).