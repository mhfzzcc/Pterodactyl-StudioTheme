<div align="center">

# ✦ Theme Studio & Store Suite

**Dual-Theme Engine, Live VPS Telemetry, Self-Register Auto-Server, Custom Store, QRIS & Integrated Live Chat untuk Pterodactyl Panel 1.x**

*Liquid Glass • Zine / Manga Editorial • V2 Dashboard & Console • Self-Register • Store & Upgrade • Live Chat + QRIS • Admin Suite*

[![Panel](https://img.shields.io/badge/Pterodactyl-1.15.3-111111?style=for-the-badge&logo=linux&logoColor=ffd000)](https://github.com/mhfzzcc/Pterodactyl-StudioTheme)
[![Themes](https://img.shields.io/badge/Themes-Liquid%20Glass%20%7C%20Zine-38bdf8?style=for-the-badge)](#1-theme-studio-dan-dual-theme-engine)
[![Store](https://img.shields.io/badge/Module-Store%20%2B%20Live%20Chat%20%2B%20QRIS-25d366?style=for-the-badge)](#3-store-custom-server-baru-dan-upgrade)
[![Workflow](https://img.shields.io/badge/Build-Zero%20Yarn%20Rebuild-10b981?style=for-the-badge)](#cara-kerja-arsitektur)
[![License](https://img.shields.io/badge/License-MIT-f59e0b?style=for-the-badge)](#lisensi)

</div>

---

## Daftar Isi

- [Tentang dan Tujuan Proyek](#tentang-dan-tujuan-proyek)
- [Preview Screenshot](#preview-screenshot)
- [Fitur Lengkap](#fitur-lengkap)
- [Cara Kerja Arsitektur](#cara-kerja-arsitektur)
- [Kompatibilitas dan Kebutuhan VPS](#kompatibilitas-dan-kebutuhan-vps)
- [Struktur Repository](#struktur-repository)
- [Instalasi](#instalasi)
- [Konfigurasi Route dan Layout](#konfigurasi-route-dan-layout)
- [Panduan Penggunaan](#panduan-penggunaan)
- [Verifikasi Setelah Instalasi](#verifikasi-setelah-instalasi)
- [Update, Backup, dan Rollback](#update-backup-dan-rollback)
- [Troubleshooting](#troubleshooting)
- [Changelog](#changelog)
- [Catatan Keamanan](#catatan-keamanan)
- [Lisensi](#lisensi)

---

## Tentang dan Tujuan Proyek

**Theme Studio & Store Suite** adalah paket tema dan modul manajemen order terpadu untuk **Pterodactyl Panel 1.x** yang menggabungkan antarmuka modern (**Liquid Glass** & **Zine / Manga Editorial**), telemetri VPS real-time, registrasi mandiri dengan auto-server gratis, toko server kustom (baru & upgrade), pembayaran **QRIS**, **Live Chat** terintegrasi, serta panel admin lengkap.

### Tujuan Utama
- **Tanpa Rebuild Frontend (`Zero Yarn Rebuild`)**: Seluruh tampilan, layout V2, drawer, dan interaksi berjalan sebagai layer CSS, JavaScript, partial Blade, dan controller Laravel terpisah.
- **Alur Terpadu dalam Satu Panel**: Pengguna dapat mendaftar mandiri, memperoleh server awal gratis (opsional), memesan server baru atau upgrade resource, mengirim bukti pembayaran, hingga berkomunikasi langsung dengan admin tanpa meninggalkan panel.
- **Konfigurasi Penuh dari UI Admin**: Identitas brand, warna tema, izin ganti tema user, harga resource, limit order, gambar QRIS, nomor WhatsApp, dan template auto-reply dikelola langsung melalui antarmuka admin.
- **Responsif Mobile & Desktop**: Dilengkapi navigasi drawer hamburger (`≡`), dock mengambang yang menyesuaikan peran akun, serta tampilan responsif di layar HP maupun desktop.

---

## Preview Screenshot

> Simpan tangkapan layar yang sudah disensor (tanpa data pribadi, rekening, email, QRIS asli, atau foto privat) ke folder `docs/screenshots/`.

| Halaman | Preview |
| :--- | :--- |
| **Dashboard Home & Live VPS Spec (Zine Mode)** | ![Dashboard Home & VPS Spec](docs/screenshots/dashboard-home-zine.jpg) |
| **Admin Theme Studio (`/admin/liquid-glass`)** | ![Admin Theme Studio](docs/screenshots/admin-theme-studio.jpg) |
| **Admin Store & Live Chat Inbox (`/admin/hfzz-store#inbox`)** | ![Admin Store & Live Chat Inbox](docs/screenshots/admin-store-inbox.jpg) |
| **Admin Settings Store & QRIS (`/admin/hfzz-store/settings`)** | ![Admin Settings Store](docs/screenshots/admin-store-settings.jpg) |

---

## Fitur Lengkap

### 1. Theme Studio dan Dual-Theme Engine
| Fitur | Detail |
| :--- | :--- |
| **Dual Tema Terpisah** | **Liquid Glass** (kaca bening, orb animasi, specular sheen, wallpaper gelap) dan **Zine / Manga Mode** (kertas halftone, border tegas, shadow solid, tipografi editorial `Unbounded` + `Space Mono`). |
| **Preset & Kustomisasi Liquid Glass** | Tersedia pilihan preset warna (seperti *Ocean Frost*, *Aurora*, *Emerald*, *Crimson*, *Minimal*), color picker (`BG`, `Orb 1–4`, `Aksen`), slider (`Blur Kaca`, `Kepekatan Kartu Kaca`, `Kecerahan Orb`, `Blur Orb`, `Sudut Membulat`, `Durasi Animasi Orb`), serta toggle efek (`Animasi gerak orb`, `Tekstur noise halus`, `GSAP scroll reveal`, `Parallax server & orb`, `Lenis smooth scroll`). |
| **Kustomisasi Zine & Typewriter Hero** | Atur `Badge Kanji`, `Teks Edisi`, warna `Highlighter`, `Headline Baris 1 & 2`, `Sub-judul Hero`, serta daftar kalimat ketik tambahan (`BARIS 1 \| BARIS 2`) yang berjalan terpisah dari polling VPS 5 detik. |
| **Kustomisasi Login & Admin Panel** | Atur animasi ketikan di kotak login, mini status log, badge status & subteks login, serta kustomisasi header admin (badge, warna aksen, background mode Zine, radius kartu, tebal border, teks footer). |
| **Media & Brand** | Unggah atau tempel URL untuk *Thumbnail Preview Link (OG)*, *Logo & Favicon Panel*, serta *Wallpaper Background* khusus Liquid Glass dengan kontrol kegelapan dan opsi hapus wallpaper. |
| **Saklar Tema Berbasis Peran** | Tombol switch tema diatur lewat `allow_user_switch` dan flag `is_admin` dari `/hfzz-meta` sehingga bisa dikunci hanya untuk admin atau dibuka untuk seluruh user. |

### 2. Layout V2, Console, Drawer, dan VPS Telemetry
| Fitur | Detail |
| :--- | :--- |
| **Live VPS Spec Index (Home)** | Menampilkan jumlah hosted server, `CPU Usage`, `Load`, `Memory (RAM)`, `Storage (Disk)`, `Provider`, `CPU Model`, `Cores / Arch`, `RAM Tersedia`, `Swap Memory`, `Disk Free`, `OS`, `Kernel`, `Uptime Host`, `Network`, `Nodes / Users`, badge software (`PANEL`, `PHP`, `NGINX`, `DOCKER`), indikator **`LIVE`**, serta tombol lipat **`▸ DETAIL SPEK`** / **`▾ TUTUP DETAIL SPEK`**. |
| **Auto-Hide di Halaman Server** | Kartu `#lg-vps-host` otomatis disembunyikan ketika pengguna membuka `/server/...` agar tampilan console dan file manager tetap fokus. |
| **V2 Dashboard & Console Styling** | Layer `liquid-v2.css/js` dan `liquid-console.css/js` untuk merapikan topbar, sidebar, search cepat (`Ctrl+K`), baris `ServerRow`, `StatBlock`, `ChartBlock`, dan File Manager. |
| **Motion Library Lokal** | Menyertakan aset lokal `GSAP`, `ScrollTrigger`, dan `Lenis` di `public/vendor/`. |
| **Drawer & Member Dock** | Menu slide-out `hfzz-drawer.js` (`≡`) dengan akses cepat dan tombol logout aman, serta dock mengambang `hfzz-links.js` (`STORE / UPGRADE` dan `LIVE CHAT` dengan badge pesan belum dibaca). Posisi dock otomatis menyesuaikan (`bottom: 12px` untuk member dan `bottom: 62px` untuk admin di atas tombol tema). |

### 3. Store Custom: Server Baru dan Upgrade
| Fitur | Detail |
| :--- | :--- |
| **Halaman `/store` Terpadu** | Mendukung dua tab: **`+ BELI SERVER BARU`** (nama server + pilihan Template/Egg) dan **`UPGRADE SERVER LAMA`** (tambah resource ke server aktif milik member). |
| **Kalkulator Harga Dinamis** | Pengaturan **RAM**, **Disk**, dan **CPU** real-time dengan tarif terpisah untuk *RAM Server Baru* dan *RAM Upgrade Lama*, plus tarif flat untuk Disk dan CPU. |
| **Limit Order & Kapasitas Node** | Batas maksimal RAM (kelipatan 500 MB), Disk (kelipatan 500 MB), CPU (kelipatan 50%), batas order pending per member, serta opsi cek sisa RAM/Disk node sebelum auto-server atau approve. |
| **Default Provisioning** | Atur `Node Default`, `Egg Default`, `Databases`, `Allocations`, `Backups`, `Swap`, `Block IO (10–1000)`, opsi *Start otomatis setelah install*, dan *Matikan OOM Killer*. |
| **Pembayaran QRIS & WA** | Upload gambar QRIS (`JPG`/`PNG`/`WEBP`, maks. 4 MB) yang otomatis tampil di `/store` dan tombol *Lihat QRIS* di Live Chat, disertai catatan pendek, banner pengumuman opsional, serta tombol konfirmasi WhatsApp. |

### 4. Self-Register dan Auto-Server Gratis
| Fitur | Detail |
| :--- | :--- |
| **Tombol Daftar Dinamis (`/auth/login`)** | Disuntikkan otomatis berdasarkan `register_enabled`, `auto_server_enabled`, dan `free_ram_mb` dari endpoint `/hfzz-meta`. |
| **Konfigurasi Server Gratis (`/register`)** | Atur `RAM Gratis (MB)`, `Disk Gratis (MB)`, `CPU Gratis (%)`, batas `Max Akun Gratis / IP` (0 = bebas), dan `Teks Info Halaman Daftar`. |
| **Saklar Fitur Global** | Toggle terpisah untuk *Buka Pendaftaran Umum*, *Auto-Buat Server Gratis*, dan *Aktifkan Menu Order*. |

### 5. Live Chat Terintegrasi dan Panel Admin Order
| Fitur | Detail |
| :--- | :--- |
| **Chat 2 Arah & Bukti Privat** | Akses member di `/store#chat` dan admin di `/admin/hfzz-store#inbox`. Mendukung unggah gambar bukti transfer ke penyimpanan privat dengan kompresi otomatis. |
| **Auto-Reply & Anti-Spam** | Balasan otomatis saat member membuat order baru dan deteksi kata kunci di chat dengan pengaturan `Jeda Anti-Spam (menit)`. Mendukung placeholder dinamis: `{order_code}`, `{type}`, `{server_name}`, `{total}`, `{wa}`, `{username}`, `{ram_mb}`, `{disk_mb}`, `{cpu_pct}` — lengkap dengan *live preview* dan tombol reset default. Upload bukti transfer tidak memicu auto-reply ulang. |
| **Manajemen Order Masuk** | Penghitung `PENDING`, persetujuan order (otomatis eksekusi server/upgrade), tombol chat user, hapus order, serta **dropdown alasan penolakan** yang langsung terkirim ke chat member (termasuk opsi input manual). |
| **Template Balasan Cepat & Inbox** | Dropdown untuk memulai chat dengan user mana pun, riwayat chat, indikator belum dibaca, dan tombol template cepat (*Minta Bukti*, *Diterima*, *Selesai*). |

---

## Cara Kerja Arsitektur

1. **Injeksi `<head>` Terpusat**: `resources/views/partials/liquid-head.blade.php` dipanggil via `@include('partials.liquid-head')` pada `wrapper.blade.php` dan `layouts/admin.blade.php` untuk memuat `window.__LG_THEME__`, CSS, serta seluruh script layer.
2. **Konfigurasi Tema JSON**: Pengaturan dari `/admin/liquid-glass` disimpan di `public/liquid-theme.json` agar ringan tanpa query database berulang.
3. **Metadata Dinamis (`/hfzz-meta`)**: Disediakan `HfzzStoreController::publicMeta()` untuk mengirim `is_admin`, `register_enabled`, `auto_server_enabled`, `free_ram_mb`, dan `unread_user_chat`.
4. **Telemetri Terautentikasi (`/liquid-api/vps-info`)**: Ditangani `Base/LiquidVpsController.php` dan di-poll `public/liquid-vps.js` setiap 5 detik ketika tab aktif di halaman Home.
5. **Sinkronisasi SPA**: Hook `pushState`, `replaceState`, dan `popstate` menjaga konsistensi tampilan, navbar, kartu VPS, dan dock saat berpindah halaman di SPA Pterodactyl.

---

## Kompatibilitas dan Kebutuhan VPS

### Lingkungan yang Telah Diuji
- **Pterodactyl Panel**: `1.15.3`
- **Sistem Operasi**: `Ubuntu 24.04.5 LTS`
- **PHP**: `8.3.6` (direkomendasikan ekstensi `gd` atau `imagick` aktif untuk pemrosesan gambar bukti transfer/QRIS)
- **Web Server**: `Nginx 1.24.0` + `PHP-FPM` (`www-data`)
- **Container Engine**: `Docker 29.10.2`
- **Dependensi Composer Tambahan**: Tidak ada
- **Utilitas CLI**: `python3`, `curl`, `git`, `tar` (opsional: `node` untuk pengecekan sintaks JS)

### Spesifikasi Minimum VPS
| Level | vCPU | RAM | Swap | Disk | Cocok Untuk |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Minimum** | 1 vCPU | 1 GB | 1 GB | 20 GB SSD | Uji coba / 1–2 server ringan |
| **Rekomendasi** | 2 vCPU | 4 GB | 2 GB | 40 GB NVMe | Panel + Wings + Dual Tema + Store + Live Chat + Polling 5s |
| **Multi-User / Ramai** | 4 vCPU | 8 GB | 4 GB | 80 GB NVMe | Trafik pendaftaran, order, dan chat aktif |

### Tips Optimasi
- Pisahkan Panel dan Wings bila beban game/bot mulai tinggi.
- Aktifkan **Redis** untuk cache dan session Laravel agar endpoint `/hfzz-meta` dan `/liquid-api/vps-info` tetap ringan.
- Gunakan penyimpanan **NVMe** dan perpanjang interval polling di `public/liquid-vps.js` (`5000ms` → `10000ms`) bila VPS berspesifikasi kecil.

---

## Struktur Repository

```text
Pterodactyl-StudioTheme/
├── README.md
├── LICENSE
├── install.sh
├── .gitignore
├── docs/
│   └── screenshots/
│       ├── dashboard-home-zine.jpg
│       ├── admin-theme-studio.jpg
│       ├── admin-store-inbox.jpg
│       └── admin-store-settings.jpg
└── payload/
    ├── app/Http/Controllers/
    │   ├── Admin/LiquidGlassController.php
    │   ├── Base/LiquidVpsController.php
    │   └── HfzzStoreController.php
    ├── public/
    │   ├── vendor/                        # GSAP, ScrollTrigger, Lenis
    │   ├── liquid-dynamic.css
    │   ├── theme-zine.css
    │   ├── liquid-glass.css
    │   ├── liquid-glass-admin.css
    │   ├── liquid-v2.css & liquid-v2.js
    │   ├── liquid-console.css & .js
    │   ├── liquid-brand.js
    │   ├── liquid-motion.js
    │   ├── liquid-vps.js
    │   ├── liquid-theme.json
    │   ├── liquid-assets/
    │   ├── hfzz-store.css
    │   ├── hfzz-drawer.js
    │   └── hfzz-links.js
    └── resources/views/
        ├── partials/liquid-head.blade.php
        ├── admin/liquid-glass.blade.php
        └── hfzz/
            ├── store.blade.php
            ├── register.blade.php
            ├── admin-store.blade.php
            └── admin-settings.blade.php
```

> **Catatan:** Jangan sertakan file `routes/base.php` atau `routes/web.php` utuh di `payload/` agar tidak menimpa route bawaan pengguna lain. Pastikan isi `payload/` dan `install.sh` selalu selaras dengan modul yang diunggah pada rilis tersebut.

---

## Instalasi

### Opsi A — Clone dari GitHub
```bash
git clone [https://github.com/mhfzzcc/Pterodactyl-StudioTheme.git](https://github.com/mhfzzcc/Pterodactyl-StudioTheme.git) /tmp/pterodactyl-studio-theme
cd /tmp/pterodactyl-studio-theme
sudo bash install.sh /var/www/pterodactyl
```

### Opsi B — Dari Arsip `.tar.gz`
```bash
mkdir -p /tmp/pterodactyl-studio-theme
tar -xzf hfzz-theme-studio-bundle.tar.gz -C /tmp/pterodactyl-studio-theme
sudo bash /tmp/pterodactyl-studio-theme/install.sh /var/www/pterodactyl
```

Jika paket rilis menyertakan file migrasi database untuk tabel Store/Order/Chat/Settings, jalankan migrasi setelah instalasi:
```bash
cd /var/www/pterodactyl && sudo -u www-data php artisan migrate --force
```

Bersihkan folder staging setelah selesai (opsional):
```bash
sudo rm -rf /tmp/pterodactyl-studio-theme
```

---

## Konfigurasi Route dan Layout

### 1. Route Theme Studio (`routes/admin.php`)
Tambahkan di dalam group middleware admin pada `/var/www/pterodactyl/routes/admin.php` jika belum terdaftar oleh `install.sh`:

```php
Route::get('/liquid-glass', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'index'])->name('admin.liquid-glass');
Route::post('/liquid-glass', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'update'])->name('admin.liquid-glass.update');
Route::post('/liquid-glass/reset', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'reset'])->name('admin.liquid-glass.reset');
```

### 2. Route Endpoint Telemetri, Store, Register & Chat
Pastikan route berikut terpasang sesuai definisi di `install.sh` / file route modul Store pada paket rilis:
- **Telemetri & Metadata**: `/liquid-api/vps-info` (login wajib), `/hfzz-meta` (JSON publik untuk status registrasi, auto-server, unread chat, dan `is_admin`).
- **Member & Publik**: `/register` (self-register), `/store` dan `/store#chat` (store custom, QRIS, order, dan Live Chat member).
- **Admin (`root_admin` wajib)**: `/admin/hfzz-store` (daftar order & Live Chat inbox `/admin/hfzz-store#inbox`) serta `/admin/hfzz-store/settings` (pengaturan QRIS, auto-reply, limit, harga, tema global, server gratis, dan provisioning default).

### 3. Partial Blade Utama
Pastikan baris ini berada di dalam `<head>...</head>` pada `resources/views/templates/wrapper.blade.php` dan `resources/views/layouts/admin.blade.php`:

```blade
@include('partials.liquid-head')
```

### 4. Permission dan Cache Laravel
```bash
sudo chown -R www-data:www-data \
  /var/www/pterodactyl/public/liquid-* \
  /var/www/pterodactyl/public/theme-zine.css \
  /var/www/pterodactyl/public/hfzz-* \
  /var/www/pterodactyl/public/vendor \
  /var/www/pterodactyl/resources/views/hfzz

sudo chmod 664 /var/www/pterodactyl/public/liquid-theme.json

cd /var/www/pterodactyl \
  && sudo -u www-data php artisan route:clear \
  && sudo -u www-data php artisan view:clear \
  && sudo -u www-data php artisan view:cache
```

---

## Panduan Penggunaan

### Untuk Pengunjung & Member
1. **Daftar Mandiri (`/register`)**: Klik tombol **`+ Daftar Akun Gratis`** pada kartu login `/auth/login`. Bila auto-server aktif dan kapasitas node mencukupi, server awal langsung dibuatkan otomatis.
2. **Dashboard & Detail VPS (`/`)**: Daftar server berada di bagian atas dan kartu **VPS Spec Index** berada tepat di bawahnya. Klik **`▸ DETAIL SPEK`** untuk membuka rincian sistem host.
3. **Drawer & Logout**: Gunakan menu garis tiga (**`≡`**) untuk berpindah halaman atau logout akun dengan aman.
4. **Order Server / Upgrade (`/store`)**: Pilih **`+ BELI SERVER BARU`** atau **`UPGRADE SERVER LAMA`**, atur **RAM**, **Disk**, dan **CPU**, cek total harga serta sisa kuota pending, lalu klik **`Buat Order & Lanjut Chat Admin`**.
5. **Pembayaran & Bukti Transfer (`/store#chat`)**: Scan **QRIS** yang tampil atau ikuti instruksi balasan otomatis di Live Chat, lalu unggah foto bukti transfer.

### Untuk Admin
1. **Theme Studio (`/admin/liquid-glass`)**: Atur tema default global, izin ganti tema user, identitas brand & OG preview, label VPS, kustomisasi Zine & kalimat ketik (`BARIS 1 | BARIS 2`), preset Liquid Glass, media/wallpaper, serta tampilan login & header admin.
2. **Daftar Order & Live Chat Inbox (`/admin/hfzz-store`)**: Setujui order untuk eksekusi otomatis, tolak order memakai dropdown alasan preset (atau ketik manual) yang langsung terkirim ke chat member, dan balas pesan melalui inbox dengan tombol template cepat.
3. **Settings Store (`/admin/hfzz-store/settings`)**: Unggah/hapus gambar **QRIS**, atur template & kata kunci **auto-reply**, limit order & pengecekan kapasitas node, tema global & saklar fitur, spesifikasi server gratis, tarif RAM/Disk/CPU, serta default provisioning node/egg.

---

## Verifikasi Setelah Instalasi

```bash
cd /var/www/pterodactyl && sudo -u www-data php artisan route:list | grep -iE "liquid|hfzz|store|register"
curl -sS "https://DOMAIN-PANEL-KAMU/hfzz-meta"; echo ""
curl -sI "https://DOMAIN-PANEL-KAMU/liquid-vps.js" | head -n 1
curl -sI "https://DOMAIN-PANEL-KAMU/theme-zine.css" | head -n 1
curl -sI "https://DOMAIN-PANEL-KAMU/hfzz-store.css" | head -n 1
curl -sI "https://DOMAIN-PANEL-KAMU/hfzz-links.js" | head -n 1
```

Pastikan route terdaftar, aset CSS/JS mengembalikan **`200 OK`**, `/hfzz-meta` mengembalikan JSON valid (termasuk `is_admin`), dan `/liquid-api/vps-info` mengembalikan **`401`** saat diakses tanpa login.

---

## Update, Backup, dan Rollback

- **Backup otomatis**: `install.sh` mencadangkan file yang ditimpa ke `/root/theme-studio-backup-<TIMESTAMP>/`.
- **Update dari GitHub**:
  ```bash
  cd /tmp/pterodactyl-studio-theme && git pull
  sudo bash install.sh /var/www/pterodactyl
  ```
- **Rollback cepat**:
  ```bash
  BACKUP_DIR="/root/theme-studio-backup-<TIMESTAMP>"
  sudo cp -a "$BACKUP_DIR/." /var/www/pterodactyl/
  cd /var/www/pterodactyl && sudo -u www-data php artisan route:clear && sudo -u www-data php artisan view:clear
  ```
- **Setelah upgrade Pterodactyl**: Jalankan ulang installer, lalu pastikan `@include('partials.liquid-head')` dan seluruh route kustom masih terpasang.

---

## Troubleshooting

| Masalah | Kemungkinan Penyebab | Solusi |
| :--- | :--- | :--- |
| **Perubahan CSS/JS tidak muncul** | Cache browser atau query `?v=` lama | Lakukan *hard refresh* / tab *incognito*, naikkan `?v=` pada loader, dan jalankan `php artisan view:clear`. |
| **Tombol tema masih muncul di akun member** | Cache `hfzz-links.js` lama atau `/hfzz-meta` belum mengirim `is_admin` | Cek output `/hfzz-meta` (`"is_admin":false`), pastikan `allow_user_switch` sesuai, dan perbarui cache browser. |
| **Dock `STORE / UPGRADE` & `LIVE CHAT` hilang** | Error sintaks JS pada `hfzz-links.js` | Jalankan `node --check /var/www/pterodactyl/public/hfzz-links.js` dan perbaiki baris error. |
| **Kartu VPS terlalu jauh di bawah list server** | `min-height: 100vh` di `liquid-v2.css` menimpa Home | Pastikan override `html.lgv2-is-app body.lg-is-home #app { min-height: 0 !important; }` aktif dan `#lg-vps-host` memiliki `padding-bottom` cukup. |
| **Daftar server hilang saat refresh** | Animasi `opacity: 0` di `liquid-motion.js` atau pembungkus terkena `.lgv2-old-navbar` / `.lgv2-old-subnav` | Pastikan `revealFrom`/`fromVars`/`fromV` tidak tertahan di `opacity: 0`, pengecekan `isSafeNav()` berlaku sebelum naik ke `parentElement`, dan guard CSS `:has()` terpasang. |
| **Gagal simpan di `/admin/liquid-glass`** | Permission `liquid-theme.json` atau `liquid-assets/` salah | Set owner `www-data:www-data` dan mode `664` pada `public/liquid-theme.json`. |
| **Layout offset di layar HP** | Lebar elemen melebihi viewport / `box-sizing` | Pastikan `hfzz-store.css` terbaru (`box-sizing: border-box` & `overflow-x: hidden`) aktif. |
| **Kartu VPS muncul di `/server/...`** | `liquid-vps.js` lama ter-cache atau diblokir CSP | Pastikan versi terbaru `liquid-vps.js` merespons `200 OK` dan cek kebijakan *Content-Security-Policy* Nginx. |

---

## Changelog

### v2.0 — Store & Admin Suite Update
- Menambahkan modul **Store Custom** (beli server baru & upgrade), kalkulator tarif terpisah, limit order, dan pengecekan kapasitas node.
- Menambahkan **Self-Register (`/register`)**, opsi **Auto-Server Gratis**, dan pembatasan akun gratis per IP.
- Menambahkan **Live Chat Terintegrasi**, unggah bukti transfer privat terkompresi, **QRIS**, serta **Template Auto-Reply** dengan anti-spam dan *live preview*.
- Menambahkan **Panel Admin Store & Settings** (`/admin/hfzz-store`, `/admin/hfzz-store/settings`), dropdown alasan penolakan, dan template balasan cepat.
- Menambahkan **Dashboard V2**, styling **Console**, drawer navigasi (`≡`), member dock dengan badge belum dibaca, dan penguncian tombol tema berbasis peran (`is_admin`).
- Memperluas **Theme Studio (`/admin/liquid-glass`)** dengan preset Liquid Glass, pengaturan wallpaper, kustomisasi *Login Typewriter*, dan tampilan admin panel.
- Perbaikan responsif mobile, posisi kartu VPS tepat di bawah daftar server, dan pencegahan bug daftar server tersembunyi saat refresh.

### v1.0 — Theme Studio Initial Release
- Rilis awal dual-theme engine (**Liquid Glass** & **Zine / Manga Editorial**), *1-Click Theme Switcher*, *Multi-Line Typewriter Hero*, *Live VPS Spec Index*, dan halaman `/admin/liquid-glass`.

---

## Catatan Keamanan

- **Jangan pernah menyertakan** kredensial `.env`, API key Pterodactyl, IP privat, email pelanggan, nomor rekening/e-wallet, nomor WhatsApp pribadi, foto **QRIS asli**, maupun bukti transfer ke repository publik.
- Pastikan middleware autentikasi tetap aktif pada `/liquid-api/vps-info`, pembatasan akses privat aktif pada lampiran bukti transfer, dan pengecekan **`root_admin`** wajib di seluruh route `/admin/liquid-glass` serta `/admin/hfzz-store`.
- Selalu cadangkan database dan direktori panel sebelum melakukan instalasi atau pembaruan di server produksi.
- Untuk mencegah pendaftaran spam pada `/register`, pertimbangkan menambahkan CAPTCHA (seperti Cloudflare Turnstile).

---

## Lisensi

Proyek ini dirilis di bawah lisensi **MIT** — bebas digunakan, dimodifikasi, dan didistribusikan kembali dengan menyertakan atribusi kepada repository ini. Tambahkan file `LICENSE` standar MIT di root repository agar hak pakai tampil otomatis di GitHub.
