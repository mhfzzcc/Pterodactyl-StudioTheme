<div align="center">

# ✦ Theme Studio

**Dual-Theme Engine & Live VPS Telemetry untuk Pterodactyl Panel 1.x**

*Liquid Glass • Zine / Manga Editorial • 1-Click Switcher • Rotating Typewriter • Admin Studio*

[![Panel](https://img.shields.io/badge/Pterodactyl-1.x-111111?style=for-the-badge&logo=linux&logoColor=ffd000)](https://github.com/mhfzzcc/Pterodactyl-StudioTheme)
[![Themes](https://img.shields.io/badge/Themes-Liquid%20Glass%20%7C%20Zine-38bdf8?style=for-the-badge)](#fitur-unggulan)
[![Workflow](https://img.shields.io/badge/Build-Zero%20Yarn%20Rebuild-10b981?style=for-the-badge)](#cara-kerja-arsitektur)
[![Telemetry](https://img.shields.io/badge/VPS%20API-Live%205s%20Poll-f59e0b?style=for-the-badge)](#kebutuhan-minimum-vps)

</div>

---

## Daftar Isi

- [Tentang dan Tujuan Proyek](#tentang-dan-tujuan-proyek)
- [Fitur Unggulan](#fitur-unggulan)
- [Cara Kerja Arsitektur](#cara-kerja-arsitektur)
- [Kebutuhan Minimum VPS](#kebutuhan-minimum-vps)
- [Prasyarat Sistem](#prasyarat-sistem)
- [Struktur Repository](#struktur-repository)
- [Instalasi Lengkap](#instalasi-lengkap)
- [Konfigurasi Route Admin dan Layout](#konfigurasi-route-admin-dan-layout)
- [Cara Penggunaan](#cara-penggunaan)
- [Verifikasi Setelah Instalasi](#verifikasi-setelah-instalasi)
- [Update, Backup, dan Rollback](#update-backup-dan-rollback)
- [Troubleshooting](#troubleshooting)
- [Checklist Sebelum Upload atau Republish](#checklist-sebelum-upload-atau-republish)
- [Catatan Keamanan](#catatan-keamanan)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)

---

## Tentang dan Tujuan Proyek

**Theme Studio** adalah paket tema dan modul telemetri ringan untuk **Pterodactyl Panel 1.x** yang dirancang agar tampilan panel terasa lebih modern, responsif, dan mudah dikustomisasi langsung dari halaman admin.

### Tujuan Utama
- **Tanpa rebuild frontend (`Zero Yarn Rebuild`)**: Seluruh perubahan tampilan berjalan melalui layer CSS, JavaScript, partial Blade, dan controller ringan tanpa perlu menjalankan ulang proses kompilasi Webpack atau Yarn bawaan Pterodactyl.
- **Fleksibel untuk dua gaya visual**: Menyediakan dua karakter desain yang berbeda dalam satu paket (**Liquid Glass** dan **Zine / Manga Editorial**) sehingga admin atau pengguna dapat menyesuaikan nuansa panel tanpa mengganti instalasi tema.
- **Kontrol penuh dari UI Admin**: Pengaturan identitas panel, label VPS, teks hero, aset gambar, serta tema bawaan dikelola melalui halaman `/admin/liquid-glass` tanpa harus menyunting kode sumber setiap kali ingin mengubah teks atau warna.
- **Pemantauan VPS langsung di halaman Home**: Membantu admin maupun pengguna melihat kondisi dasar host VPS secara real-time (CPU, RAM, Swap, Disk, Load, OS, Kernel, dan Uptime) langsung dari dashboard panel.
- **Aman saat pembaruan panel**: Dilengkapi skrip instalasi dengan backup otomatis agar file inti panel tidak tertimpa sembarangan dan proses pemulihan (*rollback*) tetap cepat.

---

## Fitur Unggulan

| Kategori | Detail Implementasi |
| :--- | :--- |
| **Dual-Theme Engine** | **Liquid Glass** (efek kaca transparan tipis, specular sheen, orb animasi lembut, pengaturan transparansi) dan **Zine / Manga Mode** (latar kertas halftone, garis tepi tegas, bayangan solid, tipografi `Unbounded` + `Space Mono`). |
| **1-Click Theme Switcher** | Tombol **`記 ZINE`** / **`✦ LIQUID`** di pojok kanan bawah untuk berpindah tema seketika. Pilihan disimpan di `localStorage` browser dan izin pergantian tema dapat diatur dari admin panel. |
| **VPS Spec Live (Home)** | Kartu spesifikasi real-time (CPU, RAM, Swap, Disk, Load, OS, Kernel, Uptime, Software) lengkap dengan indikator `LIVE` berdenyut dan panel lipat **`▸ DETAIL SPEK`**. Otomatis disembunyikan saat pengguna membuka halaman `/server/...`. |
| **Multi-Line Typewriter** | Animasi teks ketik bergantian (`BARIS 1 \| BARIS 2`) pada hero Zine Mode yang berjalan terpisah dari siklus polling 5 detik sehingga animasi tidak terputus ketika data telemetri diperbarui. |
| **SPA Hook & UI Polish** | Pemantauan perpindahan halaman SPA (`pushState` / `replaceState`), perapian baris File Manager, `StatBlock`, `ChartBlock`, penyelarasan navbar agar mulus, serta penyesuaian footer dan elemen dekoratif agar ruang tampilan lebih bersih. |
| **Admin Theme Studio** | Halaman konfigurasi terpusat di **`/admin/liquid-glass`** untuk mengatur nama brand, preview OG, label info VPS, badge kanji, edisi, warna highlighter, preset glass, aset lokal, serta tombol reset ke pengaturan bawaan. |
| **Motion Library Lokal** | Menyertakan aset lokal (`GSAP`, `ScrollTrigger`, dan `Lenis`) di `public/vendor/` agar animasi tetap konsisten tanpa ketergantungan penuh pada CDN eksternal untuk script inti. |

### Penjelasan Singkat Tiap Mode Tema
- **Liquid Glass**: Cocok untuk pengguna yang menyukai tampilan modern bernuansa gelap/transparan dengan efek kilau halus (*sheen*) dan aksen latar animasi yang lembut.
- **Zine / Manga Editorial**: Cocok untuk panel yang ingin tampil menonjol dengan gaya majalah/komik cetak modern, kontras tinggi, sudut tegas, serta header dengan animasi ketik berputar.

---

## Cara Kerja Arsitektur

Theme Studio bekerja sebagai *overlay layer* di atas Pterodactyl Panel standar:

1. **Injeksi di `<head>`**: File `resources/views/partials/liquid-head.blade.php` dipanggil melalui `@include('partials.liquid-head')` pada template utama (`wrapper.blade.php` dan `layouts/admin.blade.php`) untuk memuat konfigurasi tema, stylesheet aktif, serta skrip pendukung.
2. **Konfigurasi JSON Terpusat**: Semua pengaturan dari halaman `/admin/liquid-glass` disimpan ke `public/liquid-theme.json` dan dibaca langsung oleh frontend tanpa query database berat.
3. **Telemetri Terautentikasi**: Skrip `public/liquid-vps.js` mengambil data spesifikasi dari endpoint internal **`/liquid-api/vps-info`** (ditangani oleh `Base/LiquidVpsController.php`) setiap 5 detik hanya ketika tab aktif dan pengguna berada di halaman Home.
4. **Hook Navigasi SPA**: Skrip tema memantau event `pushState`, `replaceState`, dan `popstate` sehingga gaya visual, navbar, dan status tampil/sembunyi kartu VPS selalu sinkron saat pengguna berpindah menu di aplikasi React Pterodactyl.

---

## Kebutuhan Minimum VPS

| Level | vCPU | RAM | Swap | Disk | Cocok Untuk |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Minimum** | 1 vCPU | 1 GB | 1 GB | 20 GB SSD | Uji coba atau 1–2 server ringan |
| **Rekomendasi (Smooth)** | 2 vCPU | 4 GB | 2 GB | 40 GB NVMe | Panel + Wings + dual tema + polling VPS 5 detik lancar |
| **Ramai / Multi-User** | 4 vCPU | 8 GB | 4 GB | 80 GB NVMe | Banyak pengguna, backup rutin, dan aktivitas console tinggi |

### Tips Optimasi Agar Tetap Ringan
- **Pisahkan Panel dan Wings** ketika server game atau bot mulai mengonsumsi CPU/RAM tinggi.
- **Aktifkan Redis** untuk cache dan session Laravel agar endpoint `/liquid-api/vps-info` serta autentikasi tetap responsif.
- **Gunakan penyimpanan NVMe** guna mengurangi jeda saat memuat direktori besar di File Manager.
- **Atur interval polling VPS** di `public/liquid-vps.js` (misalnya ubah dari `5000ms` menjadi `10000ms`) jika VPS berspesifikasi kecil atau sering mengalami lonjakan beban.
- **Aktifkan gzip/browser caching** pada Nginx untuk file CSS dan JavaScript statis.

---

## Prasyarat Sistem

Sebelum memulai instalasi, pastikan lingkungan server sudah memenuhi kebutuhan berikut:

- **Pterodactyl Panel 1.x** sudah terpasang dan berjalan normal (umumnya di `/var/www/pterodactyl`).
- **Akses SSH** dengan hak `sudo` atau `root`.
- **Web server** `Nginx` + `PHP-FPM` berjalan dengan user `www-data`.
- **Utilitas dasar Linux**: `python3`, `curl`, `git`, dan `tar`.

---

## Struktur Repository

```text
Pterodactyl-StudioTheme/
├── README.md
├── install.sh
├── .gitignore
└── payload/
    ├── app/Http/Controllers/
    │   ├── Admin/LiquidGlassController.php
    │   └── Base/LiquidVpsController.php
    ├── public/
    │   ├── vendor/                  # Aset lokal: GSAP, ScrollTrigger, Lenis
    │   ├── liquid-dynamic.css       # Styling utama Liquid Glass & variabel dinamis
    │   ├── theme-zine.css           # Styling penuh mode Zine / Manga Editorial
    │   ├── liquid-brand.js          # Sinkronisasi brand, judul, dan elemen header
    │   ├── liquid-motion.js         # Animasi scroll, reveal, dan interaksi halus
    │   ├── liquid-vps.js            # Polling /liquid-api/vps-info & typewriter hero
    │   ├── liquid-glass.css         # Utilitas tampilan kaca tambahan
    │   ├── liquid-glass-admin.css   # Styling khusus halaman /admin/liquid-glass
    │   ├── liquid-theme.json        # Penyimpanan konfigurasi tema aktif
    │   └── liquid-assets/           # Direktori aset lokal (logo/ikon/gambar kustom)
    └── resources/views/
        ├── admin/liquid-glass.blade.php
        └── partials/liquid-head.blade.php
```

> **Catatan:** Sebaiknya **jangan** menyertakan file `routes/base.php` secara utuh di dalam `payload/` agar tidak menimpa route bawaan panel pengguna lain. Biarkan `install.sh` menyisipkan route `/liquid-api/vps-info` secara aman.

---

## Instalasi Lengkap

### Opsi A — Clone dari GitHub dan Jalankan Installer (Direkomendasikan)

```bash
git clone [https://github.com/mhfzzcc/Pterodactyl-StudioTheme.git](https://github.com/mhfzzcc/Pterodactyl-StudioTheme.git) /tmp/pterodactyl-studio-theme
cd /tmp/pterodactyl-studio-theme
sudo bash install.sh /var/www/pterodactyl
```

### Opsi B — Install dari Arsip `.tar.gz`

Jika kamu memasang dari paket rilis manual:

```bash
mkdir -p /tmp/pterodactyl-studio-theme
tar -xzf hfzz-theme-studio-bundle.tar.gz -C /tmp/pterodactyl-studio-theme
sudo bash /tmp/pterodactyl-studio-theme/install.sh /var/www/pterodactyl
```

*(Sesuaikan nama file arsip dan path instalasi apabila panel tidak berada di `/var/www/pterodactyl`.)*

### Bersihkan Staging Setelah Selesai (Opsional)

```bash
sudo rm -rf /tmp/pterodactyl-studio-theme
```

---

## Konfigurasi Route Admin dan Layout

Apabila setelah instalasi halaman `/admin/liquid-glass` belum dapat dibuka, pastikan konfigurasi berikut sudah terpasang:

### 1. Daftarkan Route di `routes/admin.php`

Tambahkan tiga baris berikut di dalam group middleware admin pada `/var/www/pterodactyl/routes/admin.php`:

```php
Route::get('/liquid-glass', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'index'])->name('admin.liquid-glass');
Route::post('/liquid-glass', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'update'])->name('admin.liquid-glass.update');
Route::post('/liquid-glass/reset', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'reset'])->name('admin.liquid-glass.reset');
```

### 2. Pastikan Partial Blade Terpanggil

Pastikan baris ini ada di dalam tag `<head>...</head>` pada dua file berikut:

```blade
@include('partials.liquid-head')
```

Lokasi file:
- `resources/views/templates/wrapper.blade.php`
- `resources/views/layouts/admin.blade.php`

### 3. Rapikan Permission dan Cache Laravel

```bash
sudo chown -R www-data:www-data /var/www/pterodactyl/public/liquid-* /var/www/pterodactyl/public/theme-zine.css /var/www/pterodactyl/public/vendor
sudo chmod 664 /var/www/pterodactyl/public/liquid-theme.json
cd /var/www/pterodactyl && sudo -u www-data php artisan route:clear && sudo -u www-data php artisan view:clear
```

---

## Cara Penggunaan

### 1. Untuk Pengguna / Member
- **Berpindah tema**: Klik tombol **`記 ZINE`** atau **`✦ LIQUID`** di pojok kanan bawah layar (jika admin mengaktifkan izin ganti tema). Pilihan otomatis tersimpan di browser masing-masing (`localStorage`).
- **Melihat detail VPS**: Pada halaman Home (`/`), klik **`▸ DETAIL SPEK`** untuk membuka rincian lengkap (OS, Kernel, Uptime, Swap, Load, Provider) atau **`▾ TUTUP DETAIL SPEK`** untuk melipatnya kembali.
- **Mode fokus server**: Saat membuka halaman pengelolaan server (`/server/...`), kartu spesifikasi VPS otomatis disembunyikan agar ruang console, file manager, dan menu server tetap lega.

### 2. Untuk Admin (Theme Studio)
Buka **`/admin/liquid-glass`** (atau klik menu **Theme Studio** di sidebar admin). Dari halaman ini kamu bisa mengelola:
- **Identitas Panel & OG Preview**: Nama brand, teks metadata preview tautan, dan aset visual yang tersimpan di `public/liquid-assets/`.
- **Tema Default Global**: Menentukan apakah pengunjung pertama melihat **Liquid Glass** atau **Zine / Manga Mode** secara bawaan.
- **Izin Ganti Tema**: Mengatur apakah pengguna biasa boleh berpindah tema sendiri atau mengikuti tema default admin.
- **Label Info VPS**: Mengisi **Label Provider / Region VPS**, **Label Network VPS**, dan **Catatan VPS** pada kartu telemetri Home.
- **Kustomisasi Zine / Manga**: Mengatur badge kanji, teks edisi, warna highlighter, dan daftar kalimat animasi ketik.
- **Preset Liquid Glass**: Menyesuaikan nuansa/transparansi tampilan kaca.
- **Reset Default**: Mengembalikan seluruh konfigurasi `liquid-theme.json` ke kondisi awal jika diperlukan.

### 3. Format Kalimat Ketik Tambahan (Zine Mode)
Di kolom **Kalimat Ketik Tambahan**, masukkan **1 pasangan per baris** dengan pemisah tanda pipa (`|`):

```text
DEPLOY BOT. | ZERO DRAMA.
FULL POWER. | STAY ONLINE.
NODE READY. | 24/7 UPTIME.
```

Bagian kiri akan ditampilkan sebagai baris pertama, dan bagian kanan sebagai baris kedua secara bergantian.

### 4. Kustomisasi Lanjutan (Opsional)
- **Ubah kecepatan polling telemetri**: Cari interval `5000` (dalam milidetik) di `public/liquid-vps.js`, lalu sesuaikan misalnya ke `10000` untuk memperpanjang jeda refresh ke 10 detik.
- **Ubah gaya detail**: Aturan warna dan tata letak masing-masing tema berada terpisah di `public/liquid-dynamic.css` (Liquid Glass) dan `public/theme-zine.css` (Zine Mode).

---

## Verifikasi Setelah Instalasi

Jalankan perintah ini untuk memastikan route dan aset statis sudah terbaca dengan benar:

```bash
cd /var/www/pterodactyl && sudo -u www-data php artisan route:list | grep -i liquid
curl -sI "https://DOMAIN-PANEL-KAMU/liquid-vps.js" | head -n 1
curl -sI "https://DOMAIN-PANEL-KAMU/theme-zine.css" | head -n 1
curl -sI "https://DOMAIN-PANEL-KAMU/liquid-dynamic.css" | head -n 1
```

Hasil yang diharapkan:
- Route `/liquid-api/vps-info` dan `/admin/liquid-glass` muncul di daftar route Laravel.
- Permintaan ke file CSS/JS mengembalikan **`HTTP/2 200`** atau **`HTTP/1.1 200 OK`**.
- Endpoint **`/liquid-api/vps-info`** mengembalikan status **`401`** saat diakses tanpa sesi login, dan mengembalikan JSON spesifikasi VPS saat diakses dalam keadaan login.

---

## Update, Backup, dan Rollback

### Lokasi Backup Otomatis
Setiap kali dijalankan, `install.sh` menyimpan salinan file lama yang ditimpa ke direktori:

```text
/root/theme-studio-backup-<TIMESTAMP>/
```

### Cara Update Tema
```bash
cd /tmp/pterodactyl-studio-theme && git pull
sudo bash install.sh /var/www/pterodactyl
```

### Rollback Cepat dari Backup
```bash
BACKUP_DIR="/root/theme-studio-backup-<TIMESTAMP>"
sudo cp -a "$BACKUP_DIR/." /var/www/pterodactyl/
cd /var/www/pterodactyl && sudo -u www-data php artisan route:clear && sudo -u www-data php artisan view:clear
```

### Setelah Upgrade Pterodactyl Panel
Jalankan ulang `sudo bash install.sh /var/www/pterodactyl` setiap selesai meng-upgrade versi Pterodactyl, lalu pastikan kembali `wrapper.blade.php`, `layouts/admin.blade.php`, `routes/admin.php`, dan `routes/base.php` masih memuat konfigurasi Theme Studio.

---

## Troubleshooting

| Gejala / Masalah | Kemungkinan Penyebab | Solusi |
| :--- | :--- | :--- |
| **Tampilan lama masih muncul** | Cache browser atau cache view Laravel belum diperbarui | Lakukan *hard refresh* (`Ctrl+Shift+R`) atau buka tab *incognito*, lalu jalankan `php artisan view:clear`. |
| **Gagal menyimpan pengaturan di `/admin/liquid-glass`** | Permission file JSON atau folder aset bukan milik `www-data` | Jalankan `chown -R www-data:www-data` pada `public/liquid-theme.json` & `public/liquid-assets/`, lalu set `chmod 664` pada `liquid-theme.json`. |
| **Kartu VPS tetap muncul di dalam `/server/...`** | Browser memuat `liquid-vps.js` versi lama atau terhalang kebijakan cache/CSP | Pastikan `liquid-vps.js` merespons `200 OK`, lakukan *hard refresh*, dan cek header *Content-Security-Policy* di Nginx. |
| **Font atau style tidak termuat** | Header *Content-Security-Policy* (CSP) Nginx terlalu ketat | Periksa konfigurasi CSP pada blok `server` Nginx agar mengizinkan aset lokal dan sumber font yang dipakai. |
| **Data VPS gagal dimuat / error `500`** | Controller belum ter-copy lengkap atau cache route bermasalah | Jalankan `php artisan route:clear`, cek `Base/LiquidVpsController.php`, dan lihat error terbaru di `storage/logs/laravel-*.log`. |
| **Error `Permission denied` di `/tmp`** | Folder staging sebelumnya dibuat dengan `sudo` | Hapus terlebih dahulu dengan `sudo rm -rf /tmp/pterodactyl-studio-theme`, lalu ulangi proses clone. |

---

## Checklist Sebelum Upload atau Republish

- Hapus `payload/routes/base.php` jika sebelumnya ikut tersalin agar tidak menimpa file route milik pengguna lain.
- Periksa seluruh isi `payload/public/liquid-assets/` agar tidak ada gambar atau file pribadi yang ikut terunggah.
- Bersihkan isi `payload/public/liquid-theme.json` dari data spesifik server pribadi.
- Pastikan `.gitignore` mengabaikan `*.bak`, `.DS_Store`, `Thumbs.db`, dan arsip kompresi lokal (`*.tar.gz`, `*.zip`).

---

## Catatan Keamanan

- **Jangan menyertakan informasi sensitif** seperti alamat IP privat, token API, kredensial database, atau catatan internal di `public/liquid-theme.json` maupun `public/liquid-assets/` sebelum melakukan *push* ke repository publik.
- **Pertahankan middleware autentikasi sesi** pada endpoint `/liquid-api/vps-info` agar informasi spesifikasi VPS tidak dapat dibaca oleh pengunjung tanpa login.
- Selalu lakukan backup sebelum menyunting file Blade atau route bawaan Pterodactyl.

---

## Kontribusi

Kontribusi untuk perbaikan bug, optimasi performa, maupun dukungan versi Pterodactyl baru sangat terbuka:

1. *Fork* repository ini.
2. Buat branch baru untuk perubahan kamu.
3. Uji perubahan di instalasi panel percobaan.
4. Kirim *Pull Request* dengan deskripsi perubahan yang jelas.

---

## Lisensi

Gunakan dan modifikasi sesuai kebutuhan panel kamu. Mohon sertakan kredit ke repository ini apabila me-*republish* atau menjadikannya basis proyek lain.
