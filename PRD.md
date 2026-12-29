# Product Requirements Document (PRD) - FINAL

## Sistem Informasi Bengkel Motor & Katalog Sparepart (Web App + POS + WhatsApp Checkout)

* **Versi Dokumen:** 2.0 (Final MVP — Siap Eksekusi AI Coding)

* **Jenis Produk:** Web Application (Landing Page Publik, Katalog E-Commerce, Tracking Invoice, & Dashboard Admin/Kasir)

* **Tech Stack Utama:** Laravel 13, Tailwind CSS 4 (`@theme` CSS-first), **Livewire 3 / Alpine.js (SPA-like tanpa refresh halaman)**, MySQL/PostgreSQL

* **Motion Stack:** Lenis (Smooth Scroll), Motion / GSAP + ScrollTrigger (opsional untuk showcase sinematik), CSS/Tailwind GPU Transitions

* **Tahap Proyek:** MVP (Minimum Viable Product)

* **Pembaca Utama:** Developer/AI Coding, Desainer UI/UX, dan Pemilik Bengkel

## 1. Tujuan & Latar Belakang (Problem Statement)

### Masalah yang Diselesaikan

* Pencatatan servis dan penjualan *sparepart* secara manual rawan selisih stok, antrean tidak terpantau, dan menyulitkan rekap omzet.

* Pelanggan yang ingin menanyakan ketersediaan *sparepart* atau *booking* servis harus mengetik ulang detail pesanan di WhatsApp, sehingga lambat dan sering salah paham.

* Belum adanya media digital yang modern untuk menampilkan profil bengkel, daftar paket servis, dan status pengerjaan motor secara transparan.

* Interaksi web tradisional yang sering *reload/refresh* halaman terasa lambat dan mengganggu kenyamanan pengguna saat memilih *sparepart* atau memfilter kategori.

### Alasan Produk Dibuat & Target Bisnis

* Menggabungkan operasional internal bengkel (CRUD *sparepart*, antrean servis, POS kasir) dengan halaman publik modern yang terasa **cepat seperti aplikasi native (tanpa refresh halaman)**, penuh animasi adaptif 60fps, dan langsung mengonversi pengunjung menjadi pesanan via WhatsApp.

* Meningkatkan kepercayaan pelanggan melalui tampilan profesional (mengacu pada **`design.md`**), sistem ulasan terverifikasi (wajib login), dan fitur pelacakan status servis mandiri menggunakan **ID Invoice**.

## 2. Target Audiens & Persona

| Persona | Peran | Kebutuhan Utama | Pain Points | 
| ----- | ----- | ----- | ----- | 
| **Admin / Pemilik** | Pengelola Sistem | CRUD *sparepart*, kelola mekanik, moderasi ulasan, pantau omzet, dan terima notifikasi stok menipis. | Sulit melacak barang cepat habis dan rekap transaksi harian. | 
| **Kasir / Service Advisor** | Operasional Depan | Input antrean servis cepat, tambah *sparepart* ke nota, konfirmasi order WA. | Harus menghitung manual dan menulis ulang nota ke WA. | 
| **Mekanik** | Eksekutor Servis | Melihat daftar antrean motor dan mengubah status pengerjaan. | Info keluhan pelanggan kadang tidak jelas atau tertukar. | 
| **Pelanggan (Guest)** | Pengunjung Umum | Menjelajahi katalog, paket servis, ulasan, dan melacak status servis via ID Invoice. | Malas menunggu halaman *reload* setiap klik kategori/menu. | 
| **Pelanggan (Login)** | Member Terdaftar | Tambah keranjang, *checkout* otomatis ke WA (data diri otomatis terisi), dan menulis ulasan. | Tidak ingin mengisi ulang nama/no. HP setiap kali pesan. | 

## 3. Ruang Lingkup (In-Scope & Out-of-Scope)

### In-Scope (Wajib di Versi 2.0 Final)

* **Halaman Publik Modern:** Floating pill navbar (desktop) / Bottom Navigation (mobile), hero parallax 3-layer, profil bengkel, keunggulan, cuplikan katalog produk + tombol ke halaman `/products`, menu paket servis, ulasan pelanggan (termasuk form tulis ulasan khusus user login), dan footer tergabung kontak.

* **Interaksi Tanpa Refresh (SPA-like Experience):** Aksi tambah ke keranjang, update qty, filter kategori, pencarian produk, navigasi antar menu utama, dan submit ulasan wajib berjalan mulus **tanpa *full page reload***.

* **Sistem Animasi & Interaksi Adaptif (14 Ketentuan Lengkap):** Mengimplementasikan seluruh Bagian A, B, dan C pada Bagian 6 dokumen ini.

* **Autentikasi Pelanggan (Wajib Login untuk Checkout & Ulasan):** Registrasi/login pelanggan agar data pengguna otomatis tersimpan dan terpakai saat *checkout* maupun saat mengirim ulasan (isi keranjang tidak hilang saat diarahkan ke login).

* **Katalog & Checkout WhatsApp:** Pemesanan *sparepart* dan/atau *booking* servis yang menyimpan data ke database, membuat **ID Invoice unik**, lalu mengarahkan otomatis ke WhatsApp (`wa.me`) dengan pesan *pre-filled*.

* **Pelacakan Tanpa Login:** Halaman `/track` cukup memasukkan ID Invoice untuk melihat seluruh aktivitas/status servis dan rincian biaya.

* **Dashboard Admin & CRUD Lengkap:** Manajemen produk (*sparepart*), kategori, paket servis, mekanik, antrean servis, transaksi POS, dan ulasan pelanggan.

### Out-of-Scope (Ditunda ke Fase 2)

* **Payment Gateway & Webhook Otomatis (QRIS Dinamis / Midtrans / Xendit):** Ditunda karena integrasi QRIS belum siap; sementara semua pembayaran dikonfirmasi manual via WhatsApp/kasir.

* **Aplikasi Mobile Native (Android/iOS):** Fokus pada Web App responsif yang terasa seperti aplikasi (*app-like web UX*).

## 4. Fitur, User Stories, & Alur (Prioritas MoSCoW)

### A. Daftar Fitur & Prioritas

 1. **\[Must-Have\] Landing Page & Struktur Web Publik** (Floating pill navbar / Bottom nav, Hero parallax, Profil, Keunggulan, Cuplikan Katalog, Paket Servis, Ulasan, Footer+Kontak).

 2. **\[Must-Have\] SPA-like No-Refresh Interaction** (Filter kategori, pencarian, tambah/hapus keranjang, tab menu, dan navigasi berjalan mulus tanpa *refresh* halaman).

 3. **\[Must-Have\] Full Responsive Motion System (14 Ketentuan)** (Smooth scroll, parallax, micro-interactions, adaptive overlay, scroll snap, skeleton loading, FAB, dll.).

 4. **\[Must-Have\] Autentikasi Pelanggan (Register/Login/Logout)** (Wajib login sebelum *checkout*/beli dan sebelum menulis ulasan).

 5. **\[Must-Have\] Halaman Katalog Produk (`/products`) & Keranjang** (Filter kategori real-time, pencarian, detail produk dalam Bottom Sheet/Modal).

 6. **\[Must-Have\] Checkout Otomatis ke WhatsApp** (Ambil data user login + Generate ID Invoice + redirect `https://wa.me/...` berisi ringkasan pesanan + fallback tombol manual & copy pesan).

 7. **\[Must-Have\] Fitur Ulasan Terverifikasi** (User login dapat memberi rating bintang & komentar; ditampilkan di landing page dengan Scroll Snap).

 8. **\[Must-Have\] Lacak Status Servis (`/track`)** (Input ID Invoice untuk melihat *timeline* aktivitas & rincian tanpa wajib login).

 9. **\[Must-Have\] Dashboard & CRUD Admin/Kasir** (Sparepart, Mekanik, Paket Servis, Antrean Servis, Transaksi, Ulasan).

10. **\[Must-Have\] Otomatisasi Stok Aman** (`DB::transaction` & notifikasi *low stock* via Laravel Observer).

11. **\[Nice-to-Have\] Showcase Sinematik Pinned (GSAP + ScrollTrigger)** & **Export Laporan PDF/Excel** + placeholder QRIS statis.

### B. User Stories Utama

* *Sebagai pengunjung*, saya ingin berpindah kategori, mencari *sparepart*, dan menambahkan barang ke keranjang **tanpa halaman me-refresh**, dengan animasi halus di HP maupun desktop.

* *Sebagai pelanggan*, saya ingin login/daftar terlebih dahulu agar saat **checkout ke WhatsApp**, data diri saya (nama, no. HP) otomatis terisi dan riwayat pesanan tersimpan di akun saya.

* *Sebagai pelanggan (login)*, saya ingin menulis ulasan dan memberikan rating bintang untuk layanan bengkel atau produk yang saya pakai.

* *Sebagai pelanggan*, saya ingin melacak status servis motor saya cukup dengan memasukkan ID Invoice di halaman `/track`.

* *Sebagai admin*, saya ingin mengelola stok *sparepart* (CRUD), memoderasi ulasan, dan menerima peringatan saat stok menipis agar operasional bengkel tetap lancar.

* *Sebagai mekanik/kasir*, saya ingin memperbarui status servis (`Antre` → `Proses` → `Selesai` → `Lunas/Diambil`) agar pelanggan bisa langsung memantau perubahan secara akurat.

### C. User Flow Utama (Checkout WhatsApp dengan Login)

1. Pelanggan membuka Landing Page → klik **Katalog** atau **Menu Paket Servis** (transisi mulus tanpa *reload*).

2. Pelanggan memfilter kategori (indikator tab `layoutId` meluncur mulus) dan menambahkan item ke keranjang (badge keranjang & *toast dismissible* muncul instan).

3. Pelanggan klik **Checkout via WhatsApp**:

   * Jika **belum login**: muncul **Bottom Sheet (mobile) / Modal (desktop)** login/register yang halus (isi keranjang tetap tersimpan).

   * Jika **sudah login**: data pelanggan (nama, email/no. WA) otomatis terpasang.

4. Sistem menyimpan order ke database (`status: pending_wa`, terhubung ke `user_id`), membuat `invoice_code` (contoh: `INV-20261228-0012`).

5. Sistem membuka halaman konfirmasi invoice + otomatis mengarahkan ke WhatsApp admin dengan pesan terformat (ID Invoice, data pemesan, rincian item, keluhan, estimasi total).

## 5. Desain & Struktur Web Publik

### Identitas Visual

* **Referensi Tema, Warna & Gaya UI:** Wajib membaca dan mengikuti panduan lengkap pada file **`design.md`** (mencakup *design system*, skema warna, tipografi, efek permukaan/kartu, serta token Tailwind CSS 4).

### Struktur Halaman Utama (Landing Page)

1. **Floating Pill Navbar (Desktop) / Bottom Nav (Mobile):** Navigasi responsif adaptif (Menu: Beranda, Profil, Katalog, Paket Servis, Lacak Invoice, Login/Akun, Keranjang).

2. **Hero Parallax:** Judul besar *bold*, CTA utama (*Booking Servis* & *Lihat Katalog*), visual motor/bengkel dengan **3-layer parallax** saat di-scroll.

3. **Profil Bengkel:** Cerita singkat, jam operasional, dan foto/suasana bengkel sesuai komponen pada `design.md`.

4. **Keunggulan (Why Choose Us):** *Bento grid* keunggulan (Mekanik berpengalaman, *sparepart* orisinal, harga transparan, lacak servis via ID Invoice).

5. **Cuplikan Katalog Produk:** Grid/carousel produk unggulan (*Scroll Snap* di mobile & arrow navigasi di desktop) + **tombol CTA utama** menuju halaman penuh `/products`.

6. **Menu Paket Servis (Layanan Perawatan Bengkel):** Kartu daftar paket servis (Servis Ringan, Servis Besar, Ganti Oli, Tune Up, dll.) dengan estimasi harga dan tombol *Booking*.

7. **Ulasan Pelanggan:** *Scroll Snap carousel* testimoni pelanggan dengan rating bintang + tombol **Tulis Ulasan** (wajib login; buka Bottom Sheet/Modal login jika belum masuk).

8. **Footer & Kontak (Tergabung):** Satu bagian terpadu di paling bawah berisi alamat bengkel, tautan cepat, jam buka, tombol WhatsApp, media sosial, dan *mini-map* lokasi.

## 6. UI/UX Motion & Interactive Specifications (14 Ketentuan Final)

### A. Fondasi Animasi Utama (Core Motion System)

1. **Global Smooth Scroll (Lenis)**

   * *Tujuan:* Menghilangkan kesan kaku pada scroll bawaan browser dan memberikan inersia gerakan yang mengalir halus di seluruh halaman.

   * *Perilaku:* Seluruh halaman menggunakan smooth scrolling berbasis lerp yang tetap kompatibel dengan CSS `position: sticky`, anchor link, dan interaksi sentuhan (`touch`).

   * *Kriteria Penerimaan:* Scroll berjalan mulus pada mouse wheel, trackpad, maupun layar sentuh, serta otomatis nonaktif pada pengaturan `prefers-reduced-motion`.

2. **Hero Section Staggered Reveal & Multi-Layer Parallax (Motion)**

   * *Tujuan:* Memberikan impresi pertama yang dinamis serta menciptakan kesan kedalaman ruang (*depth*) saat pengguna mulai men-scroll.

   * *Perilaku:*

     * *Initial Load:* Elemen utama (Badge, Headline, Sub-headline, CTA) muncul berurutan (*stagger*) dengan jeda `0.08s` menggunakan fisika *spring*.

     * *On-Scroll Parallax:* Terdiri dari 3 lapisan kecepatan berbeda (Background lambat `0% -> 20%`, Text memudar & naik `-40px`, Foreground Visual cepat `-80px`) yang terikat langsung pada progres scroll.

   * *Kriteria Penerimaan:* Sinkron 1:1 dengan Lenis tanpa jitter, intensitas dikurangi 50% pada layar mobile (`< 768px`), dan statis saat `prefers-reduced-motion` aktif.

3. **Micro-Interactions & Tactile Feedback (Motion)**

   * *Tujuan:* Membuat setiap elemen klik terasa responsif, taktil, dan "bernyawa".

   * *Perilaku:* Kartu terangkat (`y: -4px`) saat di-hover; tombol membal ke dalam (`scale: 0.97`) dengan kurva *spring* (`stiffness: 400, damping: 25`) saat ditekan.

   * *Kriteria Penerimaan:* Respons visual terjadi `< 50ms` tanpa menggeser tata letak elemen di sekitarnya (*zero layout shift*).

4. **Scroll-Triggered Content Reveal (Motion `whileInView`)**

   * *Tujuan:* Menjaga ritme visual agar konten mengalir alami saat halaman dijelajahi ke bawah.

   * *Perilaku:* Blok konten dan grid melakukan transisi `fade-up` saat 20% bagiannya masuk ke viewport (`once: true`).

   * *Kriteria Penerimaan:* Tidak ada elemen yang tertahan dalam kondisi transparan jika pengguna men-scroll dengan cepat.

5. **Shared Layout Navigation & Tabs (Motion `layoutId`)**

   * *Tujuan:* Memberikan kesinambungan visual saat pengguna berpindah filter, kategori produk, atau menu.

   * *Perilaku:* Indikator tab aktif meluncur mulus dari posisi lama ke posisi baru alih-alih berkedip pindah.

   * *Kriteria Penerimaan:* Transisi berjalan stabil pada 60fps menggunakan akselerasi GPU.

6. **Interactive Product/Feature Showcase — Opsional (GSAP + ScrollTrigger)**

   * *Tujuan:* Menyoroti alur kerja servis atau fitur unggulan bengkel secara sinematik.

   * *Perilaku:* Layar terkunci sementara (*pinned*) saat mencapai section unggulan, dan progres scroll menggerakkan perubahan visual langkah demi langkah (*scrubbing*).

   * *Kriteria Penerimaan:* Pinning terlepas mulus di akhir bagian, dan otomatis berubah menjadi tata letak vertikal biasa di layar mobile (`< 768px`).

### B. Pola Interaksi Adaptif Lintas Perangkat (Responsive App-Like UX)

 7. **Sticky Header (Header Menempel Otomatis)**

    * *Tujuan:* Menjaga akses cepat ke navigasi utama dan konteks halaman tanpa memakan banyak ruang layar.

    * *Perilaku Adaptif:*

      * *Mobile:* Menampilkan logo ringkas dan tombol aksi cepat; otomatis mengecil (*compact*) atau bersembunyi saat scroll turun dan muncul kembali saat scroll naik (*smart hide/reveal*).

      * *Desktop & Tablet:* Tetap menempel di atas dengan menu lengkap (*floating pill*), bertransisi dari transparan menjadi efek *glassmorphism* (`backdrop-blur`) dengan border tipis setelah melewati hero section.

    * *Kriteria Penerimaan:* Tidak menyebabkan lonjakan tata letak (*layout jump*) saat statusnya berubah.

 8. **Adaptive Navigation: Bottom Navigation (Mobile) → Floating Pill / Header (Desktop)**

    * *Tujuan:* Memastikan navigasi utama selalu ergonomis sesuai cara pengguna memegang perangkat.

    * *Perilaku Adaptif:*

      * *Mobile (`< 768px`):* Muncul sebagai **Bottom Navigation** berisi 4–5 ikon utama di bagian bawah layar (*thumb-friendly*).

      * *Desktop (`>= 768px`):* Bertransformasi otomatis menjadi **Floating Pill Navbar** di atas atau terintegrasi ke header/sidebar dengan animasi indikator aktif (`layoutId`) yang sama.

    * *Kriteria Penerimaan:* Indikator aktif meluncur mulus saat berpindah menu di semua ukuran layar dan menghormati *safe-area* perangkat.

 9. **Adaptive Overlay: Bottom Sheet (Mobile) → Modal / Side Drawer (Desktop)**

    * *Tujuan:* Menampilkan filter, detail produk, keranjang, form login, atau form ulasan tanpa memindahkan pengguna ke halaman baru.

    * *Perilaku Adaptif:*

      * *Mobile (`< 768px`):* Muncul sebagai **Bottom Sheet** yang meluncur dari bawah layar dan bisa ditarik (*drag*) ke bawah untuk menutup.

      * *Desktop (`>= 768px`):* Berubah menjadi **Centered Dialog Modal** atau **Slide-over Side Drawer** dari sisi kanan layar dengan fisika *spring* yang sama.

    * *Kriteria Penerimaan:* Dapat ditutup via *drag* (mobile), klik backdrop, maupun tombol `Esc` (desktop).

10. **Scroll Snap (Geser Kartu Presisi)**

    * *Tujuan:* Memberikan pengalaman menjelajah galeri, ulasan testimoni, atau daftar produk horizontal yang rapi di semua ukuran layar.

    * *Perilaku Adaptif:*

      * *Mobile:* Menggunakan gestur *touch swipe* (`scroll-snap-type: x mandatory`) antar-kartu.

      * *Desktop:* Mendukung *trackpad horizontal swipe*, *mouse drag-to-scroll*, serta tombol panah navigasi (`Prev` / `Next`) yang muncul saat di-hover.

    * *Kriteria Penerimaan:* Berhenti presisi di setiap kartu tanpa bentrok dengan smooth scroll vertikal Lenis.

11. **Dismissible Cards & Notifications (Swipe to Dismiss / Quick Close)**

    * *Tujuan:* Memudahkan pengguna menutup notifikasi (*toast*), peringatan, atau menghapus item keranjang.

    * *Perilaku Adaptif:*

      * *Mobile:* Mendukung *Swipe to Dismiss* dengan geseran jari ke kiri/kanan (`> 40%` lebar elemen).

      * *Desktop:* Tetap mendukung *drag/swipe* via mouse/trackpad, ditambah tombol `X` (*close*) yang muncul jelas saat kursor diarahkan (*hover*) ke elemen tersebut.

    * *Kriteria Penerimaan:* Elemen yang ditutup meluncur keluar dengan mulus dan ruang kosong di sekitarnya menutup tanpa patah-patah.

12. **Refresh Control: Pull to Refresh (Mobile) → Smart Refresh Trigger (Desktop)**

    * *Tujuan:* Memberikan cara intuitif untuk memperbarui data produk/antrean servis secara *real-time* tanpa me-reload seluruh halaman.

    * *Perilaku Adaptif:*

      * *Mobile:* Menggunakan gestur *Pull to Refresh* saat layar ditarik ke bawah dari posisi puncak (`scrollY === 0`).

      * *Desktop:* Menyediakan tombol/ikon **Refresh** interaktif pada header atau indikator *"Data baru tersedia"* yang memutar ikon saat diklik dan memuat ulang komponen data secara asinkron.

    * *Kriteria Penerimaan:* Pembaruan data berjalan mulus tanpa menghilangkan posisi baca pengguna di desktop.

13. **Floating Action Button / FAB (Tombol Aksi Melayang)**

    * *Tujuan:* Menyediakan akses instan ke aksi utama (Konsultasi WA / Keranjang) dari posisi mana pun.

    * *Perilaku Adaptif:*

      * *Mobile:* Tombol bulat melayang di pojok kanan bawah (berjarak aman di atas *Bottom Navigation*).

      * *Desktop:* Muncul sebagai *Extended Pill Button* (ikon + teks singkat) di pojok kanan bawah yang melebar saat di-hover untuk kejelasan konteks.

    * *Kriteria Penerimaan:* Memiliki area sentuh minimal `48x48px` dan tidak menutupi konten krusial atau elemen footer.

14. **Skeleton Loading (Kerangka Muat Konten)**

    * *Tujuan:* Mengurangi persepsi waktu tunggu (*perceived loading time*) dan mencegah pergeseran tata letak saat data dimuat asinkron.

    * *Perilaku Adaptif:* Menyesuaikan jumlah kolom grid secara otomatis (`1 kolom` di mobile, `2 kolom` di tablet, dan `3–4 kolom` di desktop) dengan efek kilau (*shimmer*) seragam.

    * *Kriteria Penerimaan:* Dimensi skeleton identik dengan kartu asli di setiap breakpoint sehingga skor **Cumulative Layout Shift (CLS)** tetap `0`.

### C. Standar Responsivitas, Performa & Aksesibilitas (Non-Functional Motion)

* **Standar Breakpoint:** Transisi perilaku antar-perangkat mengikuti acuan `< 768px` (Mobile), `768px–1023px` (Tablet), dan `>= 1024px` (Desktop).

* **Input Agnostic:** Setiap interaksi berbasis sentuhan (*swipe/drag*) wajib memiliki padanan interaksi mouse/keyboard (*hover, click, Esc, arrow keys*) agar pengalaman di laptop/PC sama nyamannya.

* **Akselerasi GPU & Target FPS:** Seluruh animasi wajib memprioritaskan properti *hardware-accelerated* (`transform`, `opacity`, `clip-path`) untuk menjaga stabilitas **60fps** tanpa memicu *re-layout*.

* **Aksesibilitas (`prefers-reduced-motion`):** Sistem wajib mendeteksi preferensi gerakan sistem operasi pengguna; animasi parallax, stagger panjang, dan shimmer otomatis disederhanakan menjadi transisi opacity instan jika opsi ini aktif.

## 7. Persyaratan Fungsional & Non-Fungsional Teknis

### Fungsional

* CRUD lengkap untuk tabel `users` (role: `admin`, `kasir`, `mekanik`, `customer`), `products`, `categories`, `mechanics`, `service_packages`, `services`, `reviews`, dan `transactions`.

* **No-Refresh / SPA-like:** Menggunakan Livewire 3 (`wire:navigate`, `wire:click`) atau Fetch API + Alpine.js untuk seluruh interaksi katalog, keranjang, filter kategori, dan pengiriman ulasan.

* Middleware autentikasi (`auth`) melindungi aksi **Checkout/Order**, **Booking Servis**, dan **Submit Ulasan**.

* Generator pesan WhatsApp terpusat di Laravel *Service Layer* agar format konsisten dan aman dari karakter khusus (`urlencode`).

* Pencarian `/track` menampilkan *timeline* aktivitas lengkap berdasarkan `invoice_code`.

### Non-Fungsional

* **Kompatibilitas:** Responsif penuh di mobile, tablet, dan desktop pada browser modern (Chrome, Safari, Firefox, Edge).

* **Keamanan:** Autentikasi berbasis *role* (RBAC), proteksi CSRF, validasi *Form Request*, dan *rate limiting* pada endpoint `/track`, login, serta submit ulasan.

* **Integritas Data:** Menggunakan `DB::transaction` untuk mencegah *race condition* dan stok minus.

## 8. Acceptance Criteria & Kriteria Rilis

* **Tanpa Refresh:** Klik menu navigasi, filter kategori, tambah/hapus keranjang, dan kirim ulasan berjalan mulus tanpa *full page reload*.

* **Motion 14 Ketentuan:** Seluruh perilaku adaptif mobile (`<768px`) dan desktop (`>=768px`) lulus uji 60fps, `CLS = 0` saat skeleton loading, dan menghormati `prefers-reduced-motion`.

* **Wajib Login:** Pengunjung yang belum login tidak bisa menyelesaikan *checkout* maupun mengirim ulasan, dan isi keranjang tidak hilang setelah login berhasil.

* **Checkout WA:** Menekan tombol checkout selalu menghasilkan `invoice_code` unik di database (terkait `user_id`) dan membuka tautan `wa.me` berisi rincian pesanan lengkap.

* **Lacak Invoice:** Memasukkan `invoice_code` yang valid menampilkan status dan histori aktivitas; kode tidak valid menampilkan pesan ramah.

* **CRUD & Stok:** Admin dapat menambah/edit/hapus *sparepart*, dan pengurangan stok berjalan otomatis tanpa selisih.

## 9. Metrik Keberhasilan

* **Kecepatan Pencatatan:** Waktu input antrean servis dan pembuatan invoice `< 1 menit`.

* **Konversi Checkout WA:** Rasio user login yang klik *checkout* hingga berhasil membuat invoice & mengarah ke WA.

* **Akurasi Stok:** Selisih antara stok fisik dan stok sistem mendekati `0%`.

* **Performa UX & Animasi:** Respon UI filter/keranjang `< 200ms`, animasi stabil `60fps`, dan skor `CLS = 0`.

## 10. Asumsi, Risiko, & Pertanyaan Terbuka

### Asumsi & Ketergantungan

* File **`design.md`** tersedia di root proyek sebagai acuan tunggal untuk styling, warna, dan token Tailwind CSS 4.

* Nomor WhatsApp admin aktif untuk menerima pesanan dari *redirect* `wa.me`.

* Lingkungan deployment mendukung PHP 8.2+ (Laravel 13) dan Node.js/Vite (Tailwind CSS 4).

### Risiko & Mitigasi

* **Pop-up WhatsApp Diblokir Browser:** Sediakan tombol manual **"Kirim Pesan ke WhatsApp Sekarang"** dan tombol **"Salin Pesan"** di halaman sukses invoice.

* **Isi Keranjang Hilang Saat Dialihkan ke Login:** Simpan keranjang sementara di *session/localStorage*, lalu sinkronkan ke database/akun saat user berhasil login.

* **Konflik Scroll Snap & Lenis:** Isolasi area horizontal carousel agar tidak menangkap event scroll vertikal Lenis.

### Pertanyaan Terbuka (Opsional Sebelum Coding)

1. **Aturan Potong Stok:** Untuk pesanan via WA yang belum tentu langsung dibayar, apakah stok *sparepart* dikurangi saat **item masuk order/nota servis**, saat **status servis Selesai**, atau saat **status diubah Lunas** oleh admin?