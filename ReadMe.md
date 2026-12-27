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
- [Kustomisasi Lanjutan dan Tuning](#kustomisasi-lanjutan-dan-tuning)
- [Verifikasi Setelah Instalasi](#verifikasi-setelah-instalasi)
- [Update, Backup, dan Rollback](#update-backup-dan-rollback)
- [Troubleshooting](#troubleshooting)
- [Changelog](#changelog)
- [Catatan Keamanan](#catatan-keamanan)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)

---

## Tentang dan Tujuan Proyek

**Theme Studio & Store Suite** adalah paket tema dan modul manajemen order terpadu untuk **Pterodactyl Panel 1.x** yang menggabungkan antarmuka modern (**Liquid Glass** & **Zine / Manga Editorial**), telemetri VPS real-time, registrasi mandiri dengan auto-server gratis, toko server kustom (baru & upgrade), pembayaran **QRIS**, **Live Chat** terintegrasi, serta panel admin lengkap.

### Tujuan Utama
- **Tanpa Rebuild Frontend (`Zero Yarn Rebuild`)**: Seluruh tampilan, layout V2, drawer, dan interaksi berjalan sebagai layer CSS, JavaScript, partial Blade, dan controller Laravel terpisah tanpa kompilasi ulang Yarn/Webpack.
- **Alur Terpadu dalam Satu Panel**: Pengguna dapat mendaftar mandiri, memperoleh server awal gratis (opsional), memesan server baru atau upgrade resource, mengirim bukti pembayaran, hingga berkomunikasi langsung dengan admin tanpa meninggalkan panel.
- **Konfigurasi Penuh dari UI Admin**: Identitas brand, warna tema, izin ganti tema user, harga resource, limit order, gambar QRIS, nomor WhatsApp, dan template auto-reply dikelola langsung melalui antarmuka admin.
- **Responsif Mobile & Desktop**: Dilengkapi navigasi drawer hamburger (`≡`), dock mengambang yang menyesuaikan peran akun dan halaman aktif, konversi tabel order menjadi kartu vertikal di layar HP, grid Console desktop yang rapi, serta layout `box-sizing: border-box` tanpa geser ke samping.

---

## Preview Screenshot

| Halaman | Preview |
| :--- | :--- |
| **Dashboard Home & Live VPS Spec (Zine Mode)** | <img src="https://c.termai.cc/i193/oDcYD.jpg" alt="Dashboard Home & Live VPS Spec" width="280" /> |
| **Admin Theme Studio (`/admin/liquid-glass`)** | <img src="https://c.termai.cc/i133/V8mjaVn.jpg" alt="Admin Theme Studio" width="280" /> |
| **Admin Store & Live Chat Inbox (`/admin/hfzz-store#inbox`)** | <img src="https://c.termai.cc/i122/H12FQGf.jpg" alt="Admin Store & Live Chat Inbox" width="280" /> |
| **Admin Settings Store & QRIS (`/admin/hfzz-store/settings`)** | <img src="https://c.termai.cc/i105/vxKX0.jpg" alt="Admin Settings Store & QRIS" width="280" /> |

---

## Fitur Lengkap

### 1. Theme Studio dan Dual-Theme Engine
| Fitur | Detail |
| :--- | :--- |
| **Dual Tema Terpisah** | **Liquid Glass** (kaca bening, orb animasi, specular sheen, wallpaper gelap) dan **Zine / Manga Mode** (kertas halftone, border hitam tegas, shadow solid, tipografi editorial `Unbounded` + `Space Mono`). |
| **Preset & Kustomisasi Liquid Glass** | Pilihan preset warna (*Ocean Frost*, *Aurora*, *Emerald*, *Crimson*, *Minimal*), color picker (`BG`, `Orb 1–4`, `Aksen`), slider (`Blur Kaca`, `Kepekatan Kartu Kaca`, `Kecerahan Orb`, `Blur Orb`, `Sudut Membulat`, `Durasi Animasi Orb`), serta toggle efek (`Animasi gerak orb`, `Tekstur noise halus`, `GSAP scroll reveal`, `Parallax server & orb`, `Lenis smooth scroll`). |
| **Kustomisasi Zine & Typewriter Hero** | Atur `Badge Kanji`, `Teks Edisi`, warna `Highlighter`, `Headline Baris 1 & 2`, `Sub-judul Hero`, serta daftar kalimat ketik tambahan (`BARIS 1 \| BARIS 2`) yang berjalan terpisah dari polling VPS 5 detik agar animasi tidak patah saat refresh data. |
| **Kustomisasi Login & Admin Panel** | Atur animasi ketikan di kotak login, mini status log, badge status & subteks login, daftar kalimat ketik login, serta kustomisasi header admin (badge header, warna aksen, background mode Zine, radius kartu `0–24 px`, tebal border `1–4 px`, dan teks footer). |
| **Media & Brand** | Unggah file atau tempel URL untuk *Thumbnail Preview Link (OG)*, *Logo & Favicon Panel*, serta *Wallpaper Background* khusus Liquid Glass dengan kontrol kegelapan dan saklar hapus wallpaper. |
| **Saklar Tema Berbasis Peran** | Tombol switch tema diatur lewat `allow_user_switch` dan flag `is_admin` dari `/hfzz-meta`. Pada akun member biasa, tombol ganti tema (`LIQUID`, `ZINE`, `THEME STUDIO`) dapat disembunyikan otomatis dan hanya tampil bagi admin. |

### 2. Layout V2, Console, Drawer, dan VPS Telemetry
| Fitur | Detail |
| :--- | :--- |
| **Live VPS Spec Index (Home)** | Menampilkan jumlah hosted server, `CPU Usage`, `Load`, `Memory (RAM)`, `Storage (Disk)`, `Provider`, `CPU Model`, `Cores / Arch`, `RAM Tersedia`, `Swap Memory`, `Disk Free`, `OS`, `Kernel`, `Uptime Host`, `Network`, `Nodes / Users`, badge software (`PANEL`, `PHP`, `NGINX`, `DOCKER`), indikator **`LIVE`**, serta tombol lipat **`▸ DETAIL SPEK`** / **`▾ TUTUP DETAIL SPEK`**. |
| **Auto-Hide di Halaman Server** | Kartu `#lg-vps-host`, dock melayang `#hfzz-member-dock` (`STORE / UPGRADE` & `LIVE CHAT`), serta tombol tema melayang duplikat `#lg-theme-switcher` otomatis disembunyikan saat pengguna berada di `/server/...` maupun halaman Files (`html.lgv2-is-server` / `html.lgv2-is-files`) agar tidak menutup baris file paling bawah atau kartu statistik Console. |
| **V2 Dashboard & Console Styling** | Layer `liquid-v2.css/js` dan `liquid-console.css/js` untuk merapikan topbar (termasuk switch **`ZINE \| LIQUID`** dan pencarian cepat **`Ctrl+K`**), sidebar, baris `ServerRow`, `StatBlock`, `ChartBlock`, serta File Manager. |
| **Grid Statistik Console Desktop** | Pada layar desktop (`>= 1024px`), `.lgc-stat-grid` otomatis disusun **1 kolom vertikal** rapi di sisi kanan terminal sehingga kartu `ADDRESS`, `UPTIME`, `CPU`, `MEMORY`, `DISK`, dan `NETWORK` tidak penyok atau terpotong. |
| **Motion Library Lokal** | Menyertakan aset lokal `GSAP`, `ScrollTrigger`, dan `Lenis` di `public/vendor/`. |
| **Drawer & Member Dock (Home)** | Menu slide-out `hfzz-drawer.js` (`≡`) memuat akses cepat dan tombol **Logout** yang aman dari tumpukan dock. Di halaman Home (`/`), dock mengambang `hfzz-links.js` (`STORE / UPGRADE` & `LIVE CHAT` dengan badge merah jumlah pesan belum dibaca) otomatis menyesuaikan posisi (`bottom: 12px` untuk member dan `bottom: 62px` untuk admin agar tidak menimpa tombol tema). |
| **Proteksi Wrapper Daftar Server** | Guard CSS `:has()` dan pengecekan `isSafeNav()` pada `liquid-v2.js` mencegah pembungkus `ServerRow` tertahan di `opacity: 0` atau tersembunyi sebagai `.lgv2-old-navbar` / `.lgv2-old-subnav` saat halaman di-refresh. |

### 3. Store Custom: Server Baru dan Upgrade
| Fitur | Detail |
| :--- | :--- |
| **Halaman `/store` Terpadu** | Dua tab utama: **`+ BELI SERVER BARU`** (input nama server + pilihan Template/Egg) dan **`UPGRADE SERVER LAMA`** (tambah resource ke server aktif milik member). |
| **Kalkulator Harga Dinamis** | Pengaturan **RAM**, **Disk**, dan **CPU** real-time memakai stepper (`-` / `+`) dan tombol preset cepat dengan tarif terpisah untuk *RAM Server Baru* dan *RAM Upgrade Lama*, plus tarif flat untuk Disk dan CPU. |
| **Limit Order & Kapasitas Node** | Batas maksimal RAM (unit `500 MB`), Disk (unit `500 MB`), CPU (unit `50%`), batas jumlah order pending aktif per member (`0 = bebas`), serta opsi cek sisa RAM/Disk node sebelum auto-server atau approve. |
| **Pembatalan Mandiri** | Member dapat membatalkan order yang masih berstatus `PENDING` langsung dari halaman `/store`. |
| **Default Provisioning** | Atur `Node Default`, `Egg Default`, `Default Databases`, `Default Allocations`, `Default Backups`, `Default Swap (MB)`, `Default Block IO (10–1000)`, opsi *Start otomatis setelah install*, dan *Matikan OOM Killer*. |
| **Pembayaran QRIS & WA** | Upload gambar QRIS (`JPG` / `PNG` / `WEBP`, maks. `4 MB`) yang otomatis tampil di `/store` dan tombol *Lihat QRIS* di Live Chat, lengkap dengan catatan pendek bawah form, banner pengumuman opsional, serta tombol konfirmasi WhatsApp Admin. |

### 4. Self-Register dan Auto-Server Gratis
| Fitur | Detail |
| :--- | :--- |
| **Tombol Daftar Dinamis (`/auth/login`)** | Disuntikkan otomatis oleh `hfzz-links.js` ke dalam kartu login berdasarkan `register_enabled`, `auto_server_enabled`, dan `free_ram_mb` dari endpoint `/hfzz-meta`. |
| **Konfigurasi Server Gratis (`/register`)** | Atur `RAM Gratis (MB)`, `Disk Gratis (MB)`, `CPU Gratis (%)`, batas `Max Akun Gratis / IP` (`0 = bebas`), dan `Teks Info Halaman Daftar`. |
| **Saklar Fitur Global** | Toggle terpisah untuk *Buka Pendaftaran Umum*, *Auto-Buat Server Gratis*, dan *Aktifkan Menu Order*. |

### 5. Live Chat Terintegrasi dan Panel Admin Order
| Fitur | Detail |
| :--- | :--- |
| **Chat 2 Arah & Bukti Privat** | Akses member di `/store#chat` dan admin di `/admin/hfzz-store#inbox`. Mendukung unggah gambar bukti transfer ke penyimpanan privat dengan kompresi otomatis. |
| **Auto-Reply & Anti-Spam** | Balasan otomatis saat member mengirim form order baru dan deteksi kata kunci di chat dengan pengaturan `Jeda Anti-Spam Kata Kunci (menit)`. Mendukung *live preview*, tombol `Reset ke Default`, serta placeholder dinamis: `{order_code}`, `{type}`, `{server_name}`, `{total}`, `{wa}`, `{username}`, `{ram_mb}`, `{disk_mb}`, `{cpu_pct}`. Upload bukti transfer tidak memicu auto-reply ulang. |
| **Manajemen Order Masuk** | Penghitung `PENDING`, kode order (contoh: `ORD-XXXXXX`), rincian spek & total, tombol **Setujui** (eksekusi otomatis), **Chat User**, **Hapus**, serta **dropdown alasan penolakan** yang langsung terkirim ke chat member (termasuk opsi ketik manual). |
| **Template Balasan Cepat & Inbox** | Dropdown untuk memulai/membuka percakapan dengan user mana pun, daftar riwayat chat, indikator pesan belum dibaca, tombol hapus chat, dan tombol template cepat (*Minta Bukti*, *Diterima*, *Selesai*). |

---

## Cara Kerja Arsitektur

1. **Injeksi `<head>` Terpusat**: `resources/views/partials/liquid-head.blade.php` dipanggil via `@include('partials.liquid-head')` pada `wrapper.blade.php` dan `layouts/admin.blade.php` untuk memuat `window.__LG_THEME__`, CSS tema, `liquid-v2`, `liquid-console`, `liquid-motion`, `liquid-vps`, dan `hfzz-links.js`.
2. **Konfigurasi Tema JSON**: Pengaturan dari `/admin/liquid-glass` disimpan di `public/liquid-theme.json` agar ringan tanpa query database berulang.
3. **Metadata Dinamis (`/hfzz-meta`)**: Disediakan oleh `HfzzStoreController::publicMeta()` untuk menyuplai `is_admin`, `register_enabled`, `auto_server_enabled`, `free_ram_mb`, dan `unread_user_chat` (di-poll setiap 15 detik oleh `hfzz-links.js`).
4. **Telemetri Terautentikasi (`/liquid-api/vps-info`)**: Ditangani `Base/LiquidVpsController.php` dan di-poll `public/liquid-vps.js` setiap 5 detik hanya ketika tab aktif dan pengguna berada di halaman Home.
5. **Sinkronisasi SPA**: Hook `pushState`, `replaceState`, dan `popstate` menjaga konsistensi tampilan, navbar, kartu VPS, tombol tema, dan dock saat berpindah halaman di SPA React Pterodactyl.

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
- Pisahkan Panel dan Wings bila beban server game/bot mulai tinggi.
- Aktifkan **Redis** untuk cache dan session Laravel agar endpoint `/hfzz-meta`, `/liquid-api/vps-info`, dan Live Chat tetap responsif.
- Gunakan penyimpanan **NVMe** dan perpanjang interval polling pada VPS berspesifikasi kecil (lihat bagian [Kustomisasi Lanjutan dan Tuning](#kustomisasi-lanjutan-dan-tuning)).

---

## Struktur Repository

```text
Pterodactyl-StudioTheme/
├── README.md
├── LICENSE
├── install.sh
├── .gitignore
└── payload/
    ├── app/Http/Controllers/
    │   ├── Admin/LiquidGlassController.php   # Controller /admin/liquid-glass
    │   ├── Base/LiquidVpsController.php      # Controller /liquid-api/vps-info
    │   └── HfzzStoreController.php           # Store, Register, Auto-Server, Chat, QRIS & /hfzz-meta
    ├── public/
    │   ├── vendor/                           # Aset lokal: GSAP, ScrollTrigger, Lenis
    │   ├── liquid-dynamic.css                # Styling Liquid Glass & variabel dinamis
    │   ├── theme-zine.css                    # Styling Zine / Manga Editorial
    │   ├── liquid-glass.css                  # Utilitas tampilan kaca tambahan
    │   ├── liquid-glass-admin.css            # Styling halaman /admin/liquid-glass
    │   ├── liquid-v2.css & liquid-v2.js      # Layout dashboard V2, dock guard & grid Console desktop
    │   ├── liquid-console.css & .js          # Styling halaman console server
    │   ├── liquid-brand.js                   # Sinkronisasi brand & header
    │   ├── liquid-motion.js                  # Animasi reveal & scroll
    │   ├── liquid-vps.js                     # Polling telemetri VPS & typewriter hero
    │   ├── liquid-theme.json                 # Penyimpanan konfigurasi tema aktif
    │   ├── liquid-assets/                    # Aset logo/ikon/wallpaper lokal
    │   ├── hfzz-store.css                    # Styling responsif /store, /register & admin store
    │   ├── hfzz-drawer.js                    # Menu drawer garis 3 (≡) & tombol Logout
    │   └── hfzz-links.js                     # Tombol daftar login, dock member, badge chat & guard tema
    └── resources/views/
        ├── partials/liquid-head.blade.php    # Loader aset & konfigurasi tema global
        ├── admin/liquid-glass.blade.php      # UI Admin Theme Studio
        └── hfzz/
            ├── store.blade.php               # UI Store Custom, QRIS & Live Chat Member
            ├── register.blade.php            # UI Self-Register & Auto-Server
            ├── admin-store.blade.php         # UI Daftar Order, Dropdown Reject & Live Chat Inbox
            └── admin-settings.blade.php      # UI Settings Store, Harga, QRIS & Auto-Reply
```

> **Catatan:** Jangan sertakan file `routes/base.php` atau `routes/web.php` utuh di `payload/` agar tidak menimpa route bawaan pengguna lain. Pastikan isi `payload/` dan `install.sh` selalu selaras dengan modul yang diunggah pada rilis tersebut.

---

## Instalasi

### Opsi A — Clone dari GitHub (Direkomendasikan)
```bash
git clone [https://github.com/mhfzzcc/Pterodactyl-StudioTheme.git](https://github.com/mhfzzcc/Pterodactyl-StudioTheme.git) /tmp/pterodactyl-studio-theme
cd /tmp/pterodactyl-studio-theme
sudo bash install.sh /var/www/pterodactyl
```

### Opsi B — Install dari Arsip `.tar.gz`
```bash
mkdir -p /tmp/pterodactyl-studio-theme
tar -xzf hfzz-theme-studio-bundle.tar.gz -C /tmp/pterodactyl-studio-theme
sudo bash /tmp/pterodactyl-studio-theme/install.sh /var/www/pterodactyl
```

*(Sesuaikan path `/var/www/pterodactyl` jika lokasi panel kamu berbeda.)*

### Migrasi Database (Bila Disertakan di Paket Rilis)
`install.sh` saat ini berfokus menyalin payload, menambal route dasar Theme Studio & pengecualian SPA, menyisipkan `@include('partials.liquid-head')`, serta mengatur permission. Jika paket rilis yang kamu pakai menyertakan file migrasi database untuk tabel Store, Order, Chat, dan Settings, jalankan secara manual setelah instalasi:

```bash
cd /var/www/pterodactyl && sudo -u www-data php artisan migrate --force
```

### Bersihkan Folder Staging (Opsional)
```bash
sudo rm -rf /tmp/pterodactyl-studio-theme
```

---

## Konfigurasi Route dan Layout

### 1. Route Theme Studio (`routes/admin.php`)
Tambahkan di dalam group middleware admin pada `/var/www/pterodactyl/routes/admin.php` jika belum didaftarkan otomatis oleh `install.sh`:

```php
Route::group(['prefix' => 'liquid-glass'], function () {
    Route::get('/', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'index'])->name('admin.liquid-glass');
    Route::post('/', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'update'])->name('admin.liquid-glass.update');
    Route::post('/reset', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'reset'])->name('admin.liquid-glass.reset');
});
```

### 2. Route Endpoint Telemetri, Pengecualian SPA & Modul Store
Pastikan endpoint berikut terdaftar (route `HfzzStoreController` perlu dipastikan manual jika belum disisipkan otomatis oleh `install.sh`):

| Endpoint | Akses | Fungsi |
| :--- | :--- | :--- |
| `/liquid-api/vps-info` | Login wajib | JSON telemetri spesifikasi VPS (`Base\LiquidVpsController::show`, route `base.liquid-vps`) |
| Regex SPA `routes/base.php` | — | Kecualikan `register\|store\|support-chat` di `->where('react', ...)` agar tidak tertelan React router Pterodactyl |
| `/hfzz-meta` | Publik | JSON status `is_admin`, `register_enabled`, `auto_server_enabled`, `free_ram_mb`, dan `unread_user_chat` (`HfzzStoreController::publicMeta`) |
| `/register` | Publik | Halaman pendaftaran mandiri & auto-server gratis |
| `/store` & `/store#chat` | Login wajib | Halaman Store (beli baru/upgrade), QRIS, batalkan order pending, dan Live Chat member |
| `/support-chat` | Login wajib | Jalur cadangan/alias chat jika digunakan pada instalasimu (opsional; hapus dari regex SPA jika tidak dipakai) |
| `/admin/hfzz-store` & `/admin/hfzz-store#inbox` | `root_admin` wajib | Daftar order masuk, aksi approve/reject/hapus, dan Live Chat Inbox admin |
| `/admin/hfzz-store/orders/{id}/approve` | `root_admin` wajib | Menyetujui & mengeksekusi pembuatan/upgrade server |
| `/admin/hfzz-store/orders/{id}/reject` | `root_admin` wajib | Menolak order dengan alasan dari dropdown/manual |
| `/admin/hfzz-store/settings` | `root_admin` wajib | Pengaturan QRIS, auto-reply, limit order, tema global, server gratis, harga, dan default provisioning |

### 3. Partial Blade Utama
Pastikan baris berikut ada di dalam tag `<head>...</head>` pada `resources/views/templates/wrapper.blade.php` dan `resources/views/layouts/admin.blade.php`:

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

sudo chmod -R 775 /var/www/pterodactyl/public/liquid-assets
sudo chmod 664 /var/www/pterodactyl/public/liquid-theme.json

cd /var/www/pterodactyl \
  && sudo -u www-data php artisan route:clear \
  && sudo -u www-data php artisan view:clear \
  && sudo -u www-data php artisan view:cache
```

---

## Panduan Penggunaan

### A. Untuk Pengunjung & Member
1. **Daftar Akun Gratis (`/register`)**: Klik tombol **`+ Daftar Akun Gratis`** di bawah form login `/auth/login`. Jika auto-server aktif dan kapasitas node mencukupi, server awal otomatis dibuatkan.
2. **Dashboard & Detail VPS (`/`)**: Daftar server tampil di atas dan kartu **VPS Spec Index** berada tepat di bawahnya. Klik **`▸ DETAIL SPEK`** untuk membuka rincian lengkap host atau **`▾ TUTUP DETAIL SPEK`** untuk melipatnya.
3. **Pencarian Cepat & Navigasi**: Tekan **`Ctrl+K`** (desktop) atau ikon pencarian di topbar untuk mencari cepat. Di layar HP, buka menu garis tiga (**`≡`**) untuk berpindah halaman (termasuk Store & Live Chat saat sedang berada di dalam `/server/...`) atau klik **Logout / Keluar Akun**.
4. **Berpindah Tema**: Di halaman Home (`/`), klik tombol **`記 ZINE`** / **`✦ LIQUID`** di pojok kanan bawah (tersedia bila admin mengaktifkan opsi *Izinkan user ganti tema sendiri*). Saat berada di dalam **`/server/...`** atau halaman **Files**, dock dan tombol melayang kanan bawah disembunyikan otomatis — gunakan switch **`ZINE | LIQUID`** di topbar kanan atas untuk berganti tema.
5. **Order Server Baru atau Upgrade (`/store`)**:
   - Pilih tab **`+ BELI SERVER BARU`** (isi nama server & pilih Template/Egg) atau **`UPGRADE SERVER LAMA`**.
   - Atur **RAM**, **Disk**, dan **CPU** memakai tombol `-` / `+` atau tombol preset cepat.
   - Cek rincian **Total Bayar** dan sisa kuota **order pending**.
   - Klik **`Buat Order & Lanjut Chat Admin`**.
6. **Membatalkan Order `PENDING`**: Jika salah memilih spesifikasi selama order belum diproses, gunakan tombol batal pada order berstatus `PENDING` di halaman `/store`.
7. **Pembayaran QRIS & Upload Bukti Transfer (`/store#chat`)**:
   - Scan gambar **QRIS** di halaman `/store` atau tekan tombol **`Lihat QRIS`** di dalam Live Chat.
   - Ikuti instruksi balasan otomatis yang masuk dari admin, lalu unggah foto bukti transfer langsung di Live Chat (atau klik **`WhatsApp Admin`** bila perlu konfirmasi tambahan).
   - Balasan admin yang belum dibaca ditandai dengan **badge angka merah** di tombol **`LIVE CHAT`** pada dock kanan bawah di halaman Home.

### B. Untuk Admin
1. **Theme Studio (`/admin/liquid-glass`)**:
   - Pilih tema default (**Liquid Glass** atau **Zine / Manga Mode**), atur izin ganti tema user, serta tampil/sembunyi kartu VPS Home.
   - Edit identitas panel, OG preview, label provider/region VPS, warna preset Liquid Glass, wallpaper, serta kustomisasi login & tampilan admin panel.
   - Format **Kalimat Ketik Tambahan** (Hero Zine & Login Typewriter): tulis **1 pasangan per baris** dipisah tanda pipa (`|`):
     ```text
     DEPLOY BOT. | ZERO DRAMA.
     FULL POWER. | STAY ONLINE.
     NODE READY. | 24/7 UPTIME.
     ```
2. **Daftar Order Masuk (`/admin/hfzz-store`)**:
   - Klik **Setujui** untuk menyetujui dan langsung mengeksekusi pembuatan/upgrade server.
   - Klik **Tolak** untuk membuka **dropdown alasan penolakan** yang otomatis terkirim ke chat member bersama kode order. Opsi bawaan:
     - *Bukti transfer belum sesuai*
     - *Nominal transfer tidak sesuai*
     - *Slot server / node penuh*
     - *Order duplikat*
     - *Batas waktu bayar habis*
     - *Data order tidak valid*
     - *Alasan lainnya (ketik manual)...*
   - Gunakan **Chat User** untuk membuka percakapan terkait order atau **Hapus** untuk membersihkan order lama.
3. **Live Chat Inbox (`/admin/hfzz-store#inbox`)**:
   - Pilih user di daftar **Riwayat Chat** atau mulai chat baru lewat dropdown **Mulai / Buka Chat User**.
   - Periksa lampiran gambar bukti transfer dan gunakan tombol balasan cepat: **`Template: Minta Bukti`**, **`Template: Diterima`**, dan **`Template: Selesai`**.
4. **Settings Store (`/admin/hfzz-store/settings`)**:
   - **Gambar QRIS**: Unggah file `JPG` / `PNG` / `WEBP` (maks. `4 MB`) atau centang opsi hapus QRIS aktif.
   - **Template Auto-Reply & Anti-Spam**: Atur status auto-reply form order, deteksi kata kunci chat, serta **`Jeda Anti-Spam Kata Kunci (menit)`** agar balasan tidak terkirim berulang-ulang. Placeholder yang didukung: `{order_code}`, `{type}`, `{server_name}`, `{total}`, `{wa}`, `{username}`, `{ram_mb}`, `{disk_mb}`, `{cpu_pct}`. Contoh template:
     ```text
     Pembayaran:
     Via QRIS (cek gambar QRIS di Store / tombol Lihat QRIS)
     Via E-Wallet: 08xxxxxxxxxx
     Via Bank: xxxxxxxxxx a.n. Nama Pemilik

     Order: {order_code} ({type} - {server_name})
     Total: {total}
     Setelah bayar, kirim bukti transfer di Live Chat ini atau WhatsApp:
     [https://wa.me/](https://wa.me/){wa}
     ```
     Gunakan panel **Preview Balasan** untuk memeriksa hasil sebelum disimpan, atau tombol **`Reset ke Default`** untuk mengembalikan teks bawaan.
   - **Limit, Harga & Provisioning**: Atur batas maksimal order (RAM/Disk per `500 MB`, CPU per `50%`, batas pending per member), cek kapasitas node, saklar pendaftaran/auto-server/menu order, spesifikasi server gratis & batas akun per IP, tarif RAM baru vs upgrade, serta node/egg/swap/block IO/OOM killer default.

---

## Kustomisasi Lanjutan dan Tuning

- **Ubah interval polling telemetri VPS**: Di `public/liquid-vps.js`, ubah nilai `5000` (5 detik) menjadi misalnya `10000` (10 detik) untuk mengurangi beban VPS kecil.
- **Ubah interval polling badge chat / metadata**: Di `public/hfzz-links.js`, ubah nilai `15000` (15 detik) menjadi misalnya `30000` (30 detik) jika trafik panel tinggi.
- **Naikkan versi cache (`?v=`) setelah mengedit aset**: Perbarui parameter `?v=` pada tag `<link>` / `<script>` di `resources/views/partials/liquid-head.blade.php` lalu jalankan `php artisan view:clear && php artisan view:cache`.
- **Cek sintaks JavaScript setelah edit**:
  ```bash
  for f in liquid-v2.js liquid-motion.js liquid-vps.js hfzz-links.js hfzz-drawer.js; do
    node --check "/var/www/pterodactyl/public/$f" && echo "OK: $f"
  done
  ```
- **Ubah styling per tema**: Edit `public/liquid-dynamic.css` untuk mode Liquid Glass, `public/theme-zine.css` untuk mode Zine / Manga, dan `public/hfzz-store.css` untuk halaman `/store`, `/register`, serta admin store.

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

Hasil yang diharapkan:
- Seluruh route utama terdaftar di output `route:list`.
- Semua file CSS/JS mengembalikan **`HTTP/2 200`** atau **`HTTP/1.1 200 OK`**.
- **`/hfzz-meta`** mengembalikan JSON valid (memuat `is_admin`, `register_enabled`, `auto_server_enabled`, `free_ram_mb`, `unread_user_chat`).
- **`/liquid-api/vps-info`** mengembalikan **`401`** saat diakses tanpa sesi login dan JSON telemetri saat sudah login.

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
- **Setelah upgrade Pterodactyl Panel**: Jalankan ulang `install.sh`, lalu cek kembali `@include('partials.liquid-head')` pada `wrapper.blade.php` & `layouts/admin.blade.php` serta pastikan seluruh route kustom masih terpasang.

---

## Troubleshooting

| Masalah | Kemungkinan Penyebab | Solusi |
| :--- | :--- | :--- |
| **Perubahan CSS/JS tidak muncul** | Cache browser atau query `?v=` lama | Lakukan *hard refresh* (`Ctrl+Shift+R`) / tab *incognito*, naikkan `?v=` di `liquid-head.blade.php`, dan jalankan `php artisan view:clear`. |
| **Dock / `+ LIQUID` menutupi halaman Files atau Console** | Browser masih memakai cache `liquid-v2.css` lama | Pastikan blok `HFZZ-DOCK-FIX` ada di `public/liquid-v2.css`, naikkan versi `?v=` di `liquid-head.blade.php`, bersihkan cache view, lalu *hard refresh*. |
| **Kartu statistik Console desktop penyok / terpotong** | Aturan 4 kolom pada `.lgc-stat-grid` menimpa kolom kanan sempit di layar desktop | Pastikan media query `@media (min-width: 1024px)` (`HFZZ-WIN-CONSOLE-FIX`) di `public/liquid-v2.css` menetapkan `.lgc-stat-grid` menjadi `minmax(0, 1fr)` (1 kolom vertikal). |
| **Tombol tema masih muncul di akun member** | Cache `hfzz-links.js` lama atau `/hfzz-meta` belum mengirim `is_admin` | Cek output `/hfzz-meta` (`"is_admin":false`), pastikan `allow_user_switch` sesuai, dan perbarui cache browser. |
| **Dock `STORE / UPGRADE` & `LIVE CHAT` hilang di Home** | Error sintaks JS pada `hfzz-links.js` | Jalankan `node --check /var/www/pterodactyl/public/hfzz-links.js` dan perbaiki baris error. |
| **Kartu VPS terlalu jauh di bawah list server** | `min-height: 100vh` di `liquid-v2.css` menimpa Home | Pastikan override `html.lgv2-is-app body.lg-is-home #app { min-height: 0 !important; }` aktif dan `#lg-vps-host` memiliki `padding-bottom` cukup. |
| **Daftar server hilang saat refresh** | Animasi `opacity: 0` di `liquid-motion.js` atau pembungkus terkena `.lgv2-old-navbar` / `.lgv2-old-subnav` | Pastikan `revealFrom`/`fromVars`/`fromV` tidak tertahan di `opacity: 0`, pengecekan `isSafeNav()` berlaku sebelum naik ke `parentElement`, dan guard CSS `:has()` terpasang. |
| **Gagal simpan di `/admin/liquid-glass`** | Permission `liquid-theme.json` atau `liquid-assets/` salah | Set owner `www-data:www-data`, mode `664` pada `public/liquid-theme.json`, dan mode `775` pada `public/liquid-assets/`. |
| **Layout offset di layar HP** | Lebar elemen melebihi viewport / `box-sizing` | Pastikan `hfzz-store.css` terbaru (`box-sizing: border-box` & `overflow-x: hidden`) aktif. |
| **Kartu VPS muncul di `/server/...`** | `liquid-vps.js` lama ter-cache atau diblokir CSP | Pastikan versi terbaru `liquid-vps.js` merespons `200 OK` dan cek kebijakan *Content-Security-Policy* Nginx. |
| **Error `500` pada Store / Chat / VPS API** | Route belum terdaftar, tabel DB belum ada, atau error controller | Cek `php artisan route:list`, pastikan migrasi sudah dijalankan, lalu periksa baris terbaru di `storage/logs/laravel-*.log`. |

---

## Changelog

### v2.0 — Store & Admin Suite Update
- Menambahkan modul **Store Custom** (beli server baru & upgrade), kalkulator tarif terpisah, limit order, dan pengecekan kapasitas node.
- Menambahkan **Self-Register (`/register`)**, opsi **Auto-Server Gratis**, dan pembatasan akun gratis per IP.
- Menambahkan **Live Chat Terintegrasi**, unggah bukti transfer privat terkompresi, **QRIS**, serta **Template Auto-Reply** dengan anti-spam dan *live preview*.
- Menambahkan **Panel Admin Store & Settings** (`/admin/hfzz-store`, `/admin/hfzz-store/settings`), dropdown alasan penolakan, dan template balasan cepat.
- Menambahkan **Dashboard V2**, styling **Console**, drawer navigasi (`≡`), member dock dengan badge belum dibaca, dan penguncian tombol tema berbasis peran (`is_admin`).
- Memperluas **Theme Studio (`/admin/liquid-glass`)** dengan preset Liquid Glass, pengaturan wallpaper, kustomisasi *Login Typewriter*, dan tampilan admin panel.
- Menyembunyikan `#hfzz-member-dock` dan tombol melayang duplikat `#lg-theme-switcher` di halaman `/server/...` dan Files agar tidak menutupi tombol aksi file atau kartu Console.
- Memperbaiki tata letak grid statistik kanan halaman **Console desktop** (`>= 1024px`) dengan mengubah `.lgc-stat-grid` menjadi 1 kolom vertikal agar teks kartu tidak penyok atau terpotong.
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

## Kontribusi

Kontribusi berupa perbaikan bug, optimasi performa, maupun dukungan versi Pterodactyl terbaru sangat diterima:

1. *Fork* repository ini.
2. Buat branch baru untuk perubahan kamu.
3. Uji perubahan pada panel percobaan terlebih dahulu.
4. Kirim *Pull Request* beserta penjelasan perubahan yang jelas.

---

## Lisensi

Proyek ini dirilis di bawah lisensi **MIT** — bebas digunakan, dimodifikasi, dan didistribusikan kembali dengan menyertakan atribusi kepada repository ini. Tambahkan file `LICENSE` standar MIT di root repository agar informasi lisensi tampil otomatis di GitHub.
