<div align="center">

# ✦ Theme Studio & Store Suite

**Dual-Theme Engine, Live VPS Telemetry, Self-Register Auto-Server, Custom Store, QRIS & Integrated Live Chat untuk Pterodactyl Panel 1.x**

*Liquid Glass • Zine / Manga Editorial • V2 Dashboard & Console • Self-Register • Store & Upgrade • Live Chat + QRIS • Admin Suite*

[![Panel](https://img.shields.io/badge/Pterodactyl-1.x-111111?style=for-the-badge&logo=linux&logoColor=ffd000)](https://github.com/mhfzzcc/Pterodactyl-StudioTheme)
[![Themes](https://img.shields.io/badge/Themes-Liquid%20Glass%20%7C%20Zine-38bdf8?style=for-the-badge)](#1-theme-studio-dan-dual-theme-engine)
[![Store](https://img.shields.io/badge/Module-Store%20%2B%20Live%20Chat%20%2B%20QRIS-25d366?style=for-the-badge)](#3-store-custom-server-baru-dan-upgrade)
[![Workflow](https://img.shields.io/badge/Build-Zero%20Yarn%20Rebuild-10b981?style=for-the-badge)](#cara-kerja-arsitektur)
[![Telemetry](https://img.shields.io/badge/VPS%20API-Live%205s%20Poll-f59e0b?style=for-the-badge)](#kebutuhan-minimum-vps)

</div>

---

## Daftar Isi

- [Tentang dan Tujuan Proyek](#tentang-dan-tujuan-proyek)
- [Ringkasan Ekosistem dan Fitur Lengkap](#ringkasan-ekosistem-dan-fitur-lengkap)
- [Cara Kerja Arsitektur](#cara-kerja-arsitektur)
- [Kebutuhan Minimum VPS](#kebutuhan-minimum-vps)
- [Prasyarat Sistem](#prasyarat-sistem)
- [Struktur Repository](#struktur-repository)
- [Instalasi dan Integrasi](#instalasi-dan-integrasi)
- [Konfigurasi Route dan Layout](#konfigurasi-route-dan-layout)
- [Panduan Penggunaan Lengkap](#panduan-penggunaan-lengkap)
- [Verifikasi Setelah Instalasi](#verifikasi-setelah-instalasi)
- [Update, Backup, dan Rollback](#update-backup-dan-rollback)
- [Troubleshooting](#troubleshooting)
- [Checklist Sebelum Upload ke GitHub](#checklist-sebelum-upload-ke-github)
- [Catatan Keamanan](#catatan-keamanan)
- [Lisensi](#lisensi)

---

## Tentang dan Tujuan Proyek

**Theme Studio & Store Suite** adalah paket modifikasi lengkap (*all-in-one*) untuk **Pterodactyl Panel 1.x** yang menggabungkan:
1. **Sistem Dual-Theme & UI V2** (**Liquid Glass** dan **Zine / Manga Editorial**) termasuk halaman dashboard, console, dan navigasi drawer yang responsif di HP maupun desktop.
2. **Telemetri VPS Real-Time** langsung di halaman utama panel.
3. **Sistem Registrasi Mandiri & Auto-Server Gratis** untuk pengguna baru.
4. **Toko Server Kustom (Store)** untuk pembelian server baru maupun upgrade resource (RAM, Disk, CPU) dengan dukungan **QRIS**.
5. **Live Chat Terintegrasi & Panel Admin Order** lengkap dengan upload bukti transfer privat, auto-reply pintar, serta alur persetujuan/penolakan order.

### Tujuan Utama
- **Tanpa rebuild React/Webpack (`Zero Yarn Rebuild`)**: Seluruh tema, layout V2, drawer, dan injeksi navigasi berjalan lewat layer CSS, JavaScript, partial Blade, serta controller Laravel terpisah.
- **Satu Panel, Dari Promosi Hingga Eksekusi Order**: Pengunjung bisa mendaftar mandiri, langsung mendapat server uji coba gratis (opsional), lalu membeli atau meng-upgrade server dan mengirim bukti pembayaran tanpa harus keluar dari panel.
- **Kontrol Penuh dari Admin UI**: Seluruh identitas visual, izin ganti tema member, harga resource, limit order, gambar QRIS, nomor WhatsApp, dan template auto-reply dikelola langsung dari dashboard admin.
- **Ramah Layar HP (Mobile-First)**: Dilengkapi drawer navigasi hamburger (`≡`), dock mengambang yang tidak menutup tombol penting, serta konversi tabel order admin menjadi kartu responsif agar tidak terpotong di layar kecil.

---

## Ringkasan Ekosistem dan Fitur Lengkap

### 1. Theme Studio dan Dual-Theme Engine
| Fitur | Detail |
| :--- | :--- |
| **Liquid Glass Mode** | Tampilan kaca transparan lembut, efek kilau (*specular sheen*), orb animasi halus, dan pengaturan preset transparansi. |
| **Zine / Manga Mode** | Latar kertas halftone, garis tepi hitam tegas, bayangan solid, tipografi editorial (`Unbounded` + `Space Mono`), dan kartu hero bergaya majalah cetak. |
| **1-Click Switcher & Kontrol Role** | Tombol **`記 ZINE`** / **`✦ LIQUID`** di pojok kanan bawah (`localStorage`). Dapat diatur melalui flag `allow_user_switch` dan pengecekan `is_admin` dari `/hfzz-meta` sehingga tombol ganti tema **otomatis disembunyikan untuk member biasa** dan hanya muncul bagi admin (opsional). |
| **Multi-Line Typewriter Hero** | Animasi ketik bergantian (`BARIS 1 \| BARIS 2`) pada hero Zine yang berjalan terpisah dari siklus polling VPS 5 detik agar tidak patah saat data diperbarui. |
| **Admin Theme Studio (`/admin/liquid-glass`)** | Kelola nama brand, preview OG, label info VPS, badge kanji, teks edisi, warna highlighter, preset glass, aset lokal (`public/liquid-assets/`), dan tombol reset ke pengaturan default. |

### 2. Layout V2, Console, Drawer, dan VPS Telemetry
| Fitur | Detail |
| :--- | :--- |
| **Live VPS Spec Index (Home)** | Kartu spesifikasi real-time (`CPU Usage`, `Load`, `Memory/RAM`, `Storage/Disk`, `Provider`, `CPU Model`, `Cores/Arch`, `Swap`, `OS`, `Kernel`, `Uptime`) dengan indikator **`LIVE`** berdenyut dan panel lipat **`▸ DETAIL SPEK`** / **`▾ TUTUP DETAIL SPEK`**. |
| **Auto-Hide di Halaman Server** | Blok `#lg-vps-host` otomatis disembunyikan ketika pengguna membuka `/server/...` agar fokus pada console dan file manager. |
| **Dashboard V2 & Styling Console** | Layer `liquid-v2.css` / `liquid-v2.js` dan `liquid-console.css` / `liquid-console.js` untuk merapikan sidebar, topbar, baris `ServerRow`, `StatBlock`, `ChartBlock`, File Manager, serta halaman autentikasi. |
| **Motion Library Lokal** | Menggunakan aset lokal `GSAP`, `ScrollTrigger`, dan `Lenis` di `public/vendor/`. |
| **Navigation Drawer (`hfzz-drawer.js`)** | Menu slide-out dari ikon garis tiga (`≡`) yang memuat navigasi cepat ke Dashboard, Store, Live Chat, Admin (khusus admin), dan tombol **Logout / Keluar Akun** dengan posisi aman agar tidak tertutup dock mengambang. |
| **Member Floating Dock (`hfzz-links.js`)** | Tombol cepat **`STORE / UPGRADE`** dan **`LIVE CHAT`** di pojok kanan bawah lengkap dengan **badge angka pesan belum dibaca** (polling `/hfzz-meta` setiap 15 detik). Posisi otomatis menyesuaikan (`bottom: 12px` untuk member tanpa tombol tema, `bottom: 62px` untuk admin agar berada tepat di atas tombol tema). |

### 3. Store Custom: Server Baru dan Upgrade
| Fitur | Detail |
| :--- | :--- |
| **Halaman `/store` Terpadu** | Dua tab utama: **`+ BELI SERVER BARU`** (input nama server + pilihan **Template / Egg**) dan **`UPGRADE SERVER LAMA`** (tambah resource ke server milik member yang sudah ada). |
| **Kalkulator Resource Real-Time** | Pengaturan **RAM**, **Disk**, dan **CPU** memakai tombol stepper (`-` / `+`) serta tombol cepat (preset `0`, `0.5 GB`, `1 GB`, `2 GB`, dst. / `%` CPU). Mendukung tarif terpisah untuk **RAM Server Baru** dan **RAM Upgrade**, serta tarif flat untuk Disk dan CPU. |
| **Ringkasan Harga Transparan** | Rincian biaya per komponen dan **Total Bayar** dihitung otomatis sebelum order dibuat. |
| **Limit Keamanan Order** | Batas maksimal **RAM**, **Disk**, dan **CPU** per order serta batas jumlah **order pending** aktif per member (contoh: `Order pending kamu: 1/2`). |
| **Pembatalan Mandiri** | Member dapat membatalkan order yang masih berstatus `PENDING` langsung dari halaman store. |
| **QRIS & Integrasi WA** | Gambar **QRIS pembayaran** tampil langsung di halaman `/store` (dan di alur pembayaran) dengan tombol **`Buat Order & Lanjut Chat Admin`** serta tombol opsional **`WhatsApp Admin`**. |

### 4. Self-Register dan Auto-Server Gratis
| Fitur | Detail |
| :--- | :--- |
| **Tombol Daftar Dinamis di `/auth/login`** | Disuntikkan otomatis oleh `hfzz-links.js` di dalam kartu login berdasarkan status `register_enabled`, `auto_server_enabled`, dan `free_ram_mb` dari endpoint `/hfzz-meta`. |
| **Halaman `/register` Mandiri** | Registrasi akun baru langsung tanpa harus dibuatkan admin secara manual. |
| **Auto-Server Gratis Opsional** | Jika diaktifkan di admin, sistem otomatis membuatkan server gratis sesuai kapasitas RAM bawaan dengan pengecekan kapasitas node dan pembatasan pendaftaran per IP untuk mencegah penyalahgunaan. |

### 5. Live Chat Terintegrasi dan Bukti Transfer Privat
| Fitur | Detail |
| :--- | :--- |
| **Chat 2 Arah Berbasis Order** | Member mengakses lewat **`/store#chat`** dan admin mengelola lewat **`/admin/hfzz-store#inbox`**. Setiap order baru terhubung dengan kode order (contoh: `ORD-XXXXXX`). |
| **Upload Bukti Transfer / Gambar** | Kedua pihak (member & admin) dapat mengunggah foto bukti pembayaran atau lampiran gambar. File dikompresi otomatis di server dan disimpan di area **privat** agar tidak bisa diakses publik secara sembarangan. |
| **Auto-Reply Pembayaran Cerdas** | Mengirim balasan otomatis berisi instruksi pembayaran saat order baru masuk, dan dirancang **tidak mengirim balasan dobel** ketika member mengunggah gambar bukti transfer. |
| **Indikator Belum Dibaca** | Jumlah pesan baru dari admin tampil sebagai badge merah di tombol **`LIVE CHAT`** pada dock dashboard member. |

### 6. Panel Admin Store, Approval Order, dan Settings
| Fitur | Detail |
| :--- | :--- |
| **Daftar Order Masuk (`/admin/hfzz-store`)** | Menampilkan penghitung **`PENDING`**, kode order, identitas user, tipe (Server Baru / Upgrade), rincian spek, total harga, status (`PENDING`, `APPROVED`, `REJECTED`, dll.), dan tombol aksi cepat (`Chat User`, `Setujui`, `Tolak`, `Hapus`). |
| **Dropdown Alasan Reject** | Penolakan order dilengkapi **pilihan alasan siap pakai** (tidak lagi terkirim kosong): *Bukti transfer belum sesuai*, *Nominal transfer tidak sesuai*, *Slot server / node penuh*, *Order duplikat*, *Batas waktu bayar habis*, *Data order tidak valid*, plus opsi **`Alasan lainnya (ketik manual)...`**. Alasan otomatis terkirim ke chat user bersama kode order. |
| **Live Chat Inbox Admin** | Dropdown untuk memulai/membuka percakapan dengan user mana pun, daftar riwayat chat, pratinjau gambar bukti transfer, tombol hapus chat, dan **tombol template balasan cepat** (*Template: Minta Bukti*, *Template: Diterima*, *Template: Selesai*). |
| **Settings Store** | Mengatur rekening/info pembayaran, unggah gambar QRIS, nomor WhatsApp admin, status & teks auto-reply, harga RAM/Disk/CPU, limit per order, batas pending order, serta toggle registrasi mandiri & auto-server gratis. |

### 7. Optimasi Responsif Mobile
- Penerapan `box-sizing: border-box` dan `overflow-x: hidden` di `hfzz-store.css` agar header atas (`/store` dan `/admin/hfzz-store`) selalu pas 100% selebar layar HP tanpa geser ke samping.
- Tabel **Daftar Order Masuk** otomatis berubah menjadi **kartu vertikal mobile** (`.hf-resp-tbl`) lengkap dengan baris tombol aksi fleksibel (`.hf-act-row`) sehingga tombol `CHAT USER`, `TOLAK ORDER`, dan `HAPUS` tidak menembus batas bingkai kartu.
- Penyesuaian `min-height: 0` di Home (`#lg-vps-host`) serta `padding-bottom` tambahan agar kartu spesifikasi VPS rapat di bawah daftar server dan tidak tertindih dock kanan bawah.

---

## Cara Kerja Arsitektur

Seluruh paket berjalan sebagai **overlay modular** di atas Pterodactyl Panel 1.x:

1. **Injeksi `<head>` Terpusat**: `resources/views/partials/liquid-head.blade.php` dipanggil lewat `@include('partials.liquid-head')` di template panel (`wrapper.blade.php` dan `layouts/admin.blade.php`) untuk memuat `window.__LG_THEME__`, CSS tema, `liquid-v2`, `liquid-console`, `liquid-motion`, `liquid-vps`, dan `hfzz-links.js`.
2. **Konfigurasi Tema Berbasis JSON**: Pengaturan dari `/admin/liquid-glass` disimpan ke `public/liquid-theme.json` agar pembacaan tema cepat tanpa query database berulang.
3. **Metadata Dinamis (`/hfzz-meta`)**: Disediakan oleh `HfzzStoreController::publicMeta()` untuk menyuplai data ringan ke frontend:
   - `is_admin` (mengontrol visibilitas tombol tema dan posisi dock)
   - `register_enabled`, `auto_server_enabled`, `free_ram_mb` (tombol daftar dinamis di `/auth/login`)
   - `unread_user_chat` (badge pesan belum dibaca pada dock `LIVE CHAT`)
4. **Telemetri Terautentikasi (`/liquid-api/vps-info`)**: Ditangani oleh `Base/LiquidVpsController.php`, dipanggil oleh `public/liquid-vps.js` setiap 5 detik ketika tab aktif dan pengguna berada di halaman Home.
5. **Hook Navigasi SPA**: Script memantau `pushState`, `replaceState`, dan `popstate` agar navbar, kartu VPS, dock member, dan proteksi elemen React (`ServerRow`) tetap sinkron saat pengguna berpindah halaman di SPA Pterodactyl.

---

## Kebutuhan Minimum VPS

| Level | vCPU | RAM | Swap | Disk | Cocok Untuk |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Minimum** | 1 vCPU | 1 GB | 1 GB | 20 GB SSD | Uji coba / 1–2 server ringan |
| **Rekomendasi (Smooth)** | 2 vCPU | 4 GB | 2 GB | 40 GB NVMe | Panel + Wings + Dual Tema + Store + Live Chat + Polling VPS 5s |
| **Ramai / Multi-User** | 4 vCPU | 8 GB | 4 GB | 80 GB NVMe | Banyak pendaftar, trafik chat/order aktif, dan backup rutin |

### Tips Tuning Agar Tetap Ringan
- **Pisahkan Panel dan Wings** jika server bot/game pengguna mulai menyita CPU atau RAM tinggi.
- **Aktifkan Redis** untuk cache dan session Laravel agar endpoint `/hfzz-meta`, `/liquid-api/vps-info`, dan Live Chat tetap ringan.
- **Gunakan NVMe** untuk mempercepat akses File Manager dan penulisan/pembacaan lampiran bukti transfer.
- **Perpanjang interval polling** di `public/liquid-vps.js` (misalnya `5000ms` → `10000ms`) dan di `public/hfzz-links.js` (`15000ms` → `30000ms`) jika VPS sering mengalami lonjakan CPU.

---

## Prasyarat Sistem

- **Pterodactyl Panel 1.x** terpasang (standar di `/var/www/pterodactyl`).
- **Akses SSH** dengan hak `sudo` atau `root`.
- **Web Server** `Nginx` + `PHP-FPM` berjalan sebagai `www-data` (ekstensi PHP GD/Imagick aktif untuk kompresi gambar bukti transfer).
- **Utilitas dasar**: `python3`, `curl`, `git`, `tar`, dan `node` (opsional untuk cek sintaks JS).

---

## Struktur Repository

Daftar modul yang digunakan dalam ekosistem ini (sesuaikan isi `payload/` dengan file yang kamu sertakan di rilis repository):

```text
Pterodactyl-StudioTheme/
├── README.md
├── install.sh
├── .gitignore
└── payload/
    ├── app/Http/Controllers/
    │   ├── Admin/LiquidGlassController.php   # Controller /admin/liquid-glass
    │   ├── Base/LiquidVpsController.php      # Controller /liquid-api/vps-info
    │   └── HfzzStoreController.php           # Store, Register, Auto-Server, Chat, QRIS & /hfzz-meta
    ├── public/
    │   ├── vendor/                           # GSAP, ScrollTrigger, Lenis
    │   ├── liquid-dynamic.css                # Styling Liquid Glass & variabel dinamis
    │   ├── theme-zine.css                    # Styling Zine / Manga Editorial
    │   ├── liquid-glass.css                  # Utilitas kaca tambahan
    │   ├── liquid-glass-admin.css            # Styling panel /admin/liquid-glass
    │   ├── liquid-v2.css & liquid-v2.js      # Layout dashboard V2 & navigasi
    │   ├── liquid-console.css & .js          # Styling halaman console server
    │   ├── liquid-brand.js                   # Sinkronisasi brand & header
    │   ├── liquid-motion.js                  # Animasi reveal & scroll
    │   ├── liquid-vps.js                     # Polling telemetri VPS & typewriter hero
    │   ├── liquid-theme.json                 # Konfigurasi tema aktif
    │   ├── liquid-assets/                    # Aset logo/gambar lokal tema
    │   ├── hfzz-store.css                    # Styling responsif /store, /register & admin store
    │   ├── hfzz-drawer.js                    # Menu drawer garis 3 (≡) & tombol Logout
    │   └── hfzz-links.js                     # Injeksi daftar login, dock member, badge chat & guard tema
    └── resources/views/
        ├── partials/liquid-head.blade.php    # Loader aset & konfigurasi tema global
        ├── admin/liquid-glass.blade.php      # UI Admin Theme Studio
        └── hfzz/
            ├── store.blade.php               # UI Store Custom, QRIS & Live Chat Member
            ├── register.blade.php            # UI Self-Register & Auto-Server
            ├── admin-store.blade.php         # UI Daftar Order, Dropdown Reject & Live Chat Inbox
            └── admin-settings.blade.php      # UI Settings Store, Harga, QRIS & Auto-Reply
```

> **Catatan:** Jangan menyertakan file `routes/base.php` atau `routes/web.php` utuh di dalam `payload/` agar tidak menimpa route bawaan panel milik pengguna lain. Sisipkan route tambahan secara selektif melalui `install.sh` atau manual.

---

## Instalasi dan Integrasi

### Opsi A — Clone dari GitHub dan Jalankan Installer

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

*(Jika lokasi Pterodactyl berbeda dari `/var/www/pterodactyl`, sesuaikan argumen path tersebut.)*

### Migrasi / Tabel Database Store & Chat
Apabila kamu memaketkan migrasi database khusus untuk modul **Store**, **Order**, **Chat**, dan **Settings**, jalankan migrasi setelah instalasi file:

```bash
cd /var/www/pterodactyl && sudo -u www-data php artisan migrate --force
```

---

## Konfigurasi Route dan Layout

### 1. Route Admin Theme Studio (`routes/admin.php`)
Tambahkan di dalam group middleware admin jika belum terdaftar:

```php
Route::get('/liquid-glass', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'index'])->name('admin.liquid-glass');
Route::post('/liquid-glass', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'update'])->name('admin.liquid-glass.update');
Route::post('/liquid-glass/reset', [\Pterodactyl\Http\Controllers\Admin\LiquidGlassController::class, 'reset'])->name('admin.liquid-glass.reset');
```

### 2. Route Store, Register, Chat, dan Admin Store
Pastikan route berikut terdaftar dan mengarah ke `HfzzStoreController` sesuai definisi pada paket instalasimu:
- **Publik / Auth / Meta**: `/register` (self-register), `/hfzz-meta` (metadata JSON untuk UI).
- **Member (wajib login)**: `/store` (halaman store & live chat), endpoint upload bukti transfer, buat/batalkan order, dan kirim pesan chat.
- **Admin (wajib `root_admin`)**: `/admin/hfzz-store` (order & live chat inbox), `/admin/hfzz-store/orders/{id}/approve`, `/admin/hfzz-store/orders/{id}/reject`, hapus order/chat, dan halaman **Settings Store**.

*(Seluruh endpoint store, chat, bukti transfer, dan admin order wajib tetap dilindungi middleware autentikasi dan pengecekan `root_admin` untuk aksi admin.)*

### 3. Partial Blade Utama
Pastikan `@include('partials.liquid-head')` berada di dalam `<head>` pada:
- `resources/views/templates/wrapper.blade.php`
- `resources/views/layouts/admin.blade.php`

### 4. Permission dan Pembersihan Cache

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

## Panduan Penggunaan Lengkap

### A. Untuk Pengunjung & Member
1. **Daftar Akun Gratis (`/register`)**: Klik tombol **`+ Daftar Akun Gratis`** di bawah form login `/auth/login`. Jika auto-server aktif dan kapasitas node tersedia, server awal otomatis dibuatkan setelah pendaftaran.
2. **Melihat Dashboard & VPS Spec (`/`)**: Daftar server tampil di bagian atas dan kartu **VPS Spec Index** berada tepat di bawahnya. Klik **`▸ DETAIL SPEK`** untuk membuka rincian OS, Kernel, Uptime, Swap, dan Load.
3. **Navigasi Drawer & Logout**: Buka menu garis tiga (**`≡`**) untuk berpindah halaman atau klik tombol **Logout / Keluar Akun**.
4. **Membeli Server Baru atau Upgrade (`/store`)**:
   - Pilih tab **`+ BELI SERVER BARU`** (isi nama server & pilih Template/Egg) atau **`UPGRADE SERVER LAMA`**.
   - Atur **RAM**, **Disk**, dan **CPU** memakai tombol `-` / `+` atau tombol preset cepat.
   - Periksa **Total Bayar** dan batas **order pending**.
   - Klik **`Buat Order & Lanjut Chat Admin`**.
5. **Membayar & Konfirmasi (`/store#chat`)**:
   - Scan **QRIS** yang tampil di halaman Store atau ikuti instruksi auto-reply di Live Chat.
   - Unggah foto **bukti transfer** langsung di Live Chat (atau klik **`WhatsApp Admin`** bila ingin konfirmasi tambahan).
   - Jika salah memilih paket selama order masih `PENDING`, gunakan tombol **Batalkan Order**.

### B. Untuk Admin
1. **Mengatur Tema & Identitas Panel (`/admin/liquid-glass`)**:
   - Pilih tema default global (**Liquid Glass** atau **Zine / Manga Mode**) dan atur izin ganti tema user (`allow_user_switch`).
   - Edit nama brand, OG preview, label provider/region VPS, badge kanji, warna highlighter, dan preset glass.
   - Format **Kalimat Ketik Tambahan** (1 pasangan per baris dipisah `|`):
     ```text
     DEPLOY BOT. | ZERO DRAMA.
     FULL POWER. | STAY ONLINE.
     NODE READY. | 24/7 UPTIME.
     ```
2. **Mengelola Order Masuk (`/admin/hfzz-store`)**:
   - **Setujui & Eksekusi**: Menyetujui order dan langsung mengeksekusi pembuatan/upgrade server.
   - **Tolak Order**: Pilih alasan dari **dropdown preset** (atau pilih *Alasan lainnya* untuk mengetik manual), lalu konfirmasi agar alasan otomatis terkirim ke Live Chat member.
   - **Chat User / Hapus**: Buka langsung percakapan terkait order atau bersihkan order lama.
3. **Membalas Chat & Mengecek Bukti (`/admin/hfzz-store#inbox`)**:
   - Pilih user di daftar **Riwayat Chat** atau mulai chat baru lewat dropdown user.
   - Gunakan tombol template cepat (*Template: Minta Bukti*, *Template: Diterima*, *Template: Selesai*) untuk mempercepat respon.
4. **Pengaturan Store (`Settings Store`)**:
   - Ubah harga per 500 MB RAM (server baru vs upgrade), harga Disk, harga CPU, limit maksimal per order, batas order pending, gambar **QRIS**, nomor WhatsApp, teks **auto-reply**, serta toggle **self-register & auto-server gratis**.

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
- Route `/liquid-api/vps-info`, `/admin/liquid-glass`, `/store`, `/register`, `/hfzz-meta`, dan `/admin/hfzz-store` terdaftar.
- Seluruh file CSS/JS mengembalikan **`200 OK`**.
- **`/hfzz-meta`** mengembalikan JSON valid (termasuk `is_admin`, `register_enabled`, `auto_server_enabled`, `free_ram_mb`, dan `unread_user_chat`).
- **`/liquid-api/vps-info`** mengembalikan **`401`** saat belum login dan JSON telemetri saat sudah login.

---

## Update, Backup, dan Rollback

- **Backup otomatis**: `install.sh` menyimpan salinan file lama ke `/root/theme-studio-backup-<TIMESTAMP>/`.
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
- **Setelah upgrade Pterodactyl Panel**: Jalankan ulang installer, cek kembali `@include('partials.liquid-head')` pada `wrapper.blade.php` dan `layouts/admin.blade.php`, serta pastikan route kustom masih terpasang.

---

## Troubleshooting

| Gejala / Masalah | Kemungkinan Penyebab | Solusi |
| :--- | :--- | :--- |
| **Perubahan CSS/JS belum muncul di browser** | Cache browser atau query versi `?v=` lama | Lakukan *hard refresh* / buka *incognito*, naikkan parameter `?v=` di `liquid-head.blade.php` / Blade store, lalu jalankan `php artisan view:clear`. |
| **Header atau kartu order offset di HP** | Lebar elemen melebihi `100vw` atau `box-sizing` tidak `border-box` | Pastikan `hfzz-store.css` terbaru termuat (`200 OK`) dan cache-bust sudah dinaikkan. |
| **Tombol tema masih terlihat di akun member** | Cache `hfzz-links.js` lama atau `/hfzz-meta` belum mengirim `is_admin` | Cek `curl /hfzz-meta` memastikan `"is_admin":false` untuk tamu/member, lalu cek versi `hfzz-links.js` dan flag `allow_user_switch`. |
| **Dock `STORE / UPGRADE` & `LIVE CHAT` hilang** | Error sintaks JS di `hfzz-links.js` | Jalankan `node --check /var/www/pterodactyl/public/hfzz-links.js` untuk memastikan tidak ada error sintaks. |
| **Kartu VPS terlalu jauh di bawah list server** | Aturan `min-height: 100vh` dari `liquid-v2.css` menimpa Home | Pastikan override `html.lgv2-is-app body.lg-is-home #app { min-height: 0 !important; }` ada di akhir `liquid-v2.css` serta `#lg-vps-host` memiliki `padding-bottom` agar tidak tertutup dock. |
| **Daftar server sempat hilang saat refresh** | Animasi reveal `opacity: 0` di `liquid-motion.js` atau pembungkus terkena class `.lgv2-old-navbar` / `.lgv2-old-subnav` | Pastikan `revealFrom` / `fromVars` / `fromV` tidak tertahan di `opacity: 0`, pengecekan `isSafeNav()` berlaku sebelum naik ke `parentElement`, dan guard CSS `:has([class*="ServerRow"])` aktif di `liquid-v2.css`. |
| **Gagal simpan di `/admin/liquid-glass`** | Permission `liquid-theme.json` atau `liquid-assets/` salah | Set kepemilikan ke `www-data:www-data` dan mode `664` pada `public/liquid-theme.json`. |
| **Kartu VPS muncul di dalam `/server/...`** | `liquid-vps.js` lama ter-cache atau diblokir CSP | Pastikan versi terbaru `liquid-vps.js` aktif (`200 OK`) dan tidak terblokir *Content-Security-Policy* Nginx. |

---

## Checklist Sebelum Upload ke GitHub

- [ ] Hapus `payload/routes/base.php` / `routes/web.php` utuh jika sebelumnya ikut tersalin.
- [ ] **Hapus semua script probe debug sementara** (misalnya blok `?hfzz_dbg=1` di `hfzz-links.js`) dan file backup `*.bak*`.
- [ ] Kosongkan/bersihkan gambar pribadi, foto **QRIS asli**, dan bukti transfer dari `payload/public/liquid-assets/` maupun folder storage.
- [ ] Bersihkan data sensitif dari `public/liquid-theme.json` dan contoh konfigurasi (domain pribadi, nomor WhatsApp asli, email, IP server, kredensial/API key).
- [ ] Tambahkan file `.gitignore` untuk mengabaikan `*.bak*`, `.env`, `.DS_Store`, `Thumbs.db`, `storage/`, serta arsip `*.tar.gz` / `*.zip`.
- [ ] *(Opsional)* Tambahkan folder `docs/screenshots/` berisi tangkapan layar **Liquid Glass**, **Zine Mode**, **Store + QRIS**, dan **Admin Inbox** lalu tampilkan di atas Daftar Isi.

---

## Catatan Keamanan

- **Jangan pernah commit** kredensial `.env`, API key Pterodactyl, IP privat, token bot, nomor WhatsApp pribadi, email pelanggan, file bukti transfer, maupun gambar QRIS asli ke repository publik.
- Pertahankan autentikasi sesi pada `/liquid-api/vps-info`, pembatasan akses privat untuk lampiran bukti transfer, dan pengecekan hak **`root_admin`** pada seluruh route `/admin/liquid-glass` serta `/admin/hfzz-store`.
- Selalu buat backup database dan direktori `/var/www/pterodactyl` sebelum menerapkan modifikasi di server produksi.
- Untuk perlindungan tambahan dari pendaftaran massal/spam, pertimbangkan menambahkan proteksi bot/captcha (misalnya Cloudflare Turnstile) pada halaman `/register`.

---

## Lisensi

Bebas digunakan dan dimodifikasi sesuai kebutuhan panel kamu. Mohon sertakan kredit ke repository ini apabila me-*republish* atau menjadikannya basis proyek lain.
