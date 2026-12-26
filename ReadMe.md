<div align="center">

# ✦ Theme Studio

**Dual-Theme Engine & Live VPS Telemetry untuk Pterodactyl Panel**

*Liquid Glass • Zine / Manga Editorial • 1-Click Switcher • Rotating Typewriter • Admin Studio*

[![Panel](https://img.shields.io/badge/Pterodactyl-1.x-111111?style=for-the-badge&logo=linux&logoColor=ffd000)](https://github.com/mhfzzcc/Pterodactyl-StudioTheme)
[![Themes](https://img.shields.io/badge/Themes-Liquid%20Glass%20%7C%20Zine-38bdf8?style=for-the-badge)](#fitur-unggulan)
[![Workflow](https://img.shields.io/badge/Build-Zero%20Yarn%20Rebuild-10b981?style=for-the-badge)](#instalasi-cepat)
[![Telemetry](https://img.shields.io/badge/VPS%20API-Live%205s%20Poll-f59e0b?style=for-the-badge)](#kebutuhan-minimum-vps-anti-lag)

</div>

---

## Daftar Isi

- [Fitur Unggulan](#fitur-unggulan)
- [Kebutuhan Minimum VPS (Anti-Lag)](#kebutuhan-minimum-vps-anti-lag)
- [Struktur Repository](#struktur-repository)
- [Prasyarat](#prasyarat)
- [Instalasi Cepat](#instalasi-cepat)
- [Konfigurasi Route Admin & Layout](#konfigurasi-route-admin--layout)
- [Cara Penggunaan](#cara-penggunaan)
- [Verifikasi Setelah Install](#verifikasi-setelah-install)
- [Update, Backup & Rollback](#update-backup--rollback)
- [Troubleshooting](#troubleshooting)
- [Checklist Sebelum Upload / Republish](#checklist-sebelum-upload--republish)
- [Catatan Keamanan](#catatan-keamanan)
- [Lisensi](#lisensi)

---

## Fitur Unggulan

| Kategori | Detail Implementasi |
| :--- | :--- |
| **2 Tema Terpisah** | **Liquid Glass** (tint tipis, specular sheen, orb animasi, slider transparansi) dan **Zine / Manga Mode** (kertas halftone, border hitam tegas, shadow solid, `Unbounded` + `Space Mono`). |
| **1-Click Switcher** | Tombol `記 ZINE` / `✦ LIQUID` di pojok kanan bawah (tersimpan di `localStorage`, bisa diatur dari panel admin). |
| **VPS Spec Live (Home)** | Kartu spesifikasi real-time (CPU, RAM, Swap, Disk, Load, OS, Kernel, Uptime, Software), indikator `LIVE` berdenyut, dan tombol `▸ DETAIL SPEK`. Otomatis tersembunyi saat masuk `/server/...`. |
| **Multi-Line Typewriter** | Animasi ketik berputar (`BARIS 1 \| BARIS 2`) di Zine Hero yang terpisah dari polling 5 detik agar tidak patah saat refresh data. |
| **SPA & UI Polish** | Hook `pushState`/`replaceState`, perapian baris File Manager, `StatBlock`, `ChartBlock`, navbar seamless, serta penyembunyian watermark bawaan yang tidak diinginkan. |
| **Theme Studio (`/admin/liquid-glass`)** | Kelola brand name, OG preview, label VPS, badge kanji, edisi, warna highlighter, preset glass, aset, dan reset default. |

---

## Kebutuhan Minimum VPS (Anti-Lag)

| Level | vCPU | RAM | Swap | Disk | Cocok Untuk |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Minimum** | 1 vCPU | 1 GB | 1 GB | 20 GB SSD | Uji coba / 1–2 server ringan (wajib hemat tab & cache) |
| **Rekomendasi (Smooth)** | 2 vCPU | 4 GB | 2 GB | 40 GB NVMe | Panel + Wings + Liquid Glass/Zine + polling VPS 5s lancar |
| **Ramai / Multi-User** | 4 vCPU | 8 GB | 4 GB | 80 GB NVMe | Banyak user, backup rutin, dan beban console tinggi |

### Catatan Tuning Biar Nggak Ngelag
- **Pisahkan Panel & Wings** jika server game/bot mulai memakan CPU atau RAM besar.
- **Aktifkan Redis** untuk cache dan session Laravel agar `/liquid-api/vps-info` serta autentikasi tetap ringan.
- **Gunakan NVMe** untuk mengurangi *stutter* saat membuka direktori besar di File Manager.
- **Sesuaikan interval polling** di `liquid-vps.js` (misalnya dari `5000ms` ke `10000ms`) jika VPS sering mengalami *spike*.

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
    │   ├── vendor/                  # GSAP, ScrollTrigger, Lenis
    │   ├── liquid-dynamic.css
    │   ├── theme-zine.css
    │   ├── liquid-brand.js
    │   ├── liquid-motion.js
    │   ├── liquid-vps.js
    │   ├── liquid-glass.css
    │   ├── liquid-glass-admin.css
    │   ├── liquid-theme.json
    │   └── liquid-assets/
    └── resources/views/
        ├── admin/liquid-glass.blade.php
        └── partials/liquid-head.blade.php
```

> **Catatan:** Sebaiknya **jangan** menaruh `routes/base.php` utuh di dalam `payload/` agar tidak menimpa route bawaan panel milik pengguna lain; biarkan `install.sh` menyisipkan route `/liquid-api/vps-info` secara aman.

---

## Prasyarat

- Pterodactyl Panel terpasang (umumnya di `/var/www/pterodactyl`).
- Akses `sudo` atau `root` pada VPS target.
- Web server (`Nginx` + `PHP-FPM` `www-data`), `python3`, `curl`, dan `git`.

---

## Instalasi Cepat

### 1. Clone & jalankan installer

```bash
git clone [https://github.com/mhfzzcc/Pterodactyl-StudioTheme.git](https://github.com/mhfzzcc/Pterodactyl-StudioTheme.git) /tmp/pterodactyl-studio-theme
cd /tmp/pterodactyl-studio-theme
sudo bash install.sh /var/www/pterodactyl
```

### 2. Install dari arsip `.tar.gz` (opsional)

```bash
mkdir -p /tmp/pterodactyl-studio-theme
tar -xzf hfzz-theme-studio-bundle.tar.gz -C /tmp/pterodactyl-studio-theme
sudo bash /tmp/pterodactyl-studio-theme/install.sh /var/www/pterodactyl
```

---

## Konfigurasi Route Admin & Layout

Jika di VPS tujuan menu `/admin/liquid-glass` belum terdaftar, tambahkan blok berikut ke `routes/admin.php` (di dalam group middleware admin):

```php
Route::get('/liquid-glass', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'index'])->name('admin.liquid-glass');
Route::post('/liquid-glass', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'update'])->name('admin.liquid-glass.update');
Route::post('/liquid-glass/reset', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'reset'])->name('admin.liquid-glass.reset');
```

Pastikan `@include('partials.liquid-head')` berada di dalam `<head>` pada:

- `resources/views/templates/wrapper.blade.php`
- `resources/views/layouts/admin.blade.php`

Lalu bersihkan cache Laravel & rapikan permission:

```bash
sudo chown -R www-data:www-data /var/www/pterodactyl/public/liquid-* /var/www/pterodactyl/public/theme-zine.css /var/www/pterodactyl/public/vendor
sudo chmod 664 /var/www/pterodactyl/public/liquid-theme.json
cd /var/www/pterodactyl && sudo -u www-data php artisan route:clear && sudo -u www-data php artisan view:clear
```

---

## Cara Penggunaan

### Mengganti Tema
- **Untuk user/admin:** Klik tombol **`記 ZINE`** / **`✦ LIQUID`** di pojok kanan bawah (bisa diatur lewat toggle izin ganti tema di admin).
- **Untuk default global:** Buka **`/admin/liquid-glass`** (di sidebar admin tampil sebagai **Theme Studio**), pilih **Liquid Glass** atau **Zine / Manga Mode**, lalu klik **Simpan Pengaturan**.

### Format Kalimat Ketik Tambahan (Zine Mode)
Di kolom **Kalimat Ketik Tambahan**, tulis **1 pasangan per baris** dengan pemisah `|`:

```text
DEPLOY BOT. | ZERO DRAMA.
FULL POWER. | STAY ONLINE.
NODE READY. | 24/7 UPTIME.
```

### Mengatur Kartu Spesifikasi VPS
- Isi **Label Provider / Region VPS**, **Label Network VPS**, dan **Catatan VPS** di bagian *Identitas Panel & Label Info VPS*.
- Di halaman Home, klik **`▸ DETAIL SPEK`** / **`▾ TUTUP DETAIL SPEK`** untuk melipat atau membuka tabel spesifikasi lengkap.

---

## Verifikasi Setelah Install

```bash
cd /var/www/pterodactyl && sudo -u www-data php artisan route:list | grep -i liquid
curl -sI "https://DOMAIN-PANEL-KAMU/liquid-vps.js" | head -n 1
curl -sI "https://DOMAIN-PANEL-KAMU/theme-zine.css" | head -n 1
curl -sI "https://DOMAIN-PANEL-KAMU/liquid-dynamic.css" | head -n 1
```

Endpoint `/liquid-api/vps-info` harus mengembalikan `401` saat belum login dan JSON spesifikasi saat sudah terautentikasi.

---

## Update, Backup & Rollback

- **Backup otomatis:** `install.sh` menyimpan salinan file yang ditimpa ke `/root/theme-studio-backup-<TIMESTAMP>/`.
- **Update tema:**
  ```bash
  cd /tmp/pterodactyl-studio-theme && git pull
  sudo bash install.sh /var/www/pterodactyl
  ```
- **Rollback cepat dari backup:**
  ```bash
  BACKUP_DIR="/root/theme-studio-backup-<TIMESTAMP>"
  sudo cp -a "$BACKUP_DIR/." /var/www/pterodactyl/
  cd /var/www/pterodactyl && sudo -u www-data php artisan route:clear && sudo -u www-data php artisan view:clear
  ```
- **Upgrade Pterodactyl:** Jalankan ulang `sudo bash install.sh /var/www/pterodactyl` setelah upgrade panel, lalu cek kembali `wrapper.blade.php` dan `routes/base.php`.

---

## Troubleshooting

- **Tampilan lama masih muncul:** Lakukan *hard refresh* atau buka tab *incognito* untuk melewati cache browser, lalu pastikan `php artisan view:clear` sudah dijalankan.
- **Gagal simpan di `/admin/liquid-glass`:** Cek permission `public/liquid-theme.json` (`www-data:www-data`, `664`) dan `public/liquid-assets/`.
- **Kartu VPS muncul di dalam `/server/...`:** Pastikan `liquid-vps.js` versi terbaru ter-load (`200 OK`) dan tidak diblokir *Content-Security-Policy* Nginx.
- **Font / style terblokir CSP:** Periksa header `Content-Security-Policy` di konfigurasi Nginx jika memakai kebijakan ketat.
- **Error `Permission denied` di `/tmp`:** Jika sebelumnya menjalankan script dengan `sudo`, bersihkan folder staging memakai `sudo rm -rf /tmp/pterodactyl-studio-theme`.

---

## Checklist Sebelum Upload / Republish

- Hapus `payload/routes/base.php` jika tidak ingin menimpa route bawaan pengguna lain.
- Cek isi `payload/public/liquid-assets/` agar tidak ada file pribadi yang ikut ter-upload.
- Tambahkan `.gitignore` untuk mengabaikan `*.bak`, `.DS_Store`, `Thumbs.db`, dan arsip lokal.

---

## Catatan Keamanan

- Bersihkan data sensitif (IP privat, kredensial, token, atau catatan internal) dari `public/liquid-theme.json` dan `public/liquid-assets/` sebelum *push* ke GitHub.
- Pertahankan autentikasi sesi pada `/liquid-api/vps-info`.

---

## Lisensi

Gunakan dan modifikasi sesuai kebutuhan panel kamu; sertakan kredit ke repository ini jika me-*republish*.
