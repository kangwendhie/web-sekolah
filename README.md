# Web Sekolah — CMS Website Sekolah Modern

CMS (Content Management System) untuk website sekolah, dibangun dengan **Laravel 13**, **Filament 5**, **Tailwind CSS 4**, dan **Alpine.js**. Tampilannya modern dan responsif, panel adminnya mudah dipakai, dan seluruh antarmuka berbahasa Indonesia.

## Fitur

### Situs publik
- **Beranda dinamis**: slider hero (atau hero bawaan jika belum ada slide), statistik beranimasi, sambutan kepala sekolah, visi & misi, berita utama, pengumuman dan agenda, ekstrakurikuler, prestasi, galeri, testimoni, serta banner SPMB.
- **Berita**: kategori, pencarian, jumlah pembaca, waktu baca, berita terkait dan terpopuler, tombol bagikan (WhatsApp, Facebook, X).
- **Pengumuman**: bisa disematkan (tampil sebagai *ticker* di beranda) dan diberi lampiran file.
- **Agenda kegiatan**: daftar yang akan datang dan arsip, serta tombol "Simpan ke Google Calendar".
- **Galeri**: album foto dengan tata letak *masonry*, *lightbox* (bisa dinavigasi dengan keyboard), dan video YouTube.
- **Guru & Staf**: dikelompokkan per jenis (pimpinan, guru, tenaga kependidikan), dengan pencarian instan.
- **Prestasi**: bisa difilter menurut tingkat dan bidang.
- Halaman **Ekstrakurikuler**, **Fasilitas**, dan **Unduhan** (unduhan dilengkapi penghitung).
- **Halaman statis** (Sejarah, Visi & Misi, Kurikulum, dll.) yang otomatis masuk ke menu Profil, Akademik, Kesiswaan, atau SPMB.
- **Form kontak** yang dilindungi *rate limit* dan *honeypot* anti-spam, peta Google Maps, serta tombol WhatsApp mengambang.
- **Pencarian global**, `sitemap.xml`, meta SEO dan Open Graph, serta Google Analytics (opsional).
- **10 pilihan warna tema** yang bisa diganti dari panel admin tanpa menyentuh kode.

### Panel admin (`/admin`)
- **Dasbor**: statistik, berita terbaru, dan pesan masuk terbaru.
- Kelola berita (dengan editor teks kaya dan unggah gambar), kategori, pengumuman, agenda, halaman, guru & staf, prestasi, ekstrakurikuler, fasilitas, testimoni, galeri, unduhan, dan slider.
- **Kotak masuk** pesan kontak, dengan penanda belum/sudah dibaca dan tombol balas lewat email.
- **Pengaturan situs**: identitas sekolah, logo, kontak, media sosial, kepala sekolah, beranda, SPMB, warna tema, dan SEO.
- **Mode pemeliharaan**: aktifkan dari pengaturan untuk menampilkan halaman "sedang dalam perbaikan" bagi pengunjung, bisa dijadwalkan (mulai & selesai, otomatis kembali normal); halaman login dan panel admin tetap bisa diakses.
- **Backup**: buat, unduh, dan hapus cadangan berisi basis data + media langsung dari panel (menu Sistem → Backup).
- **Peran pengguna**:
  - *Administrator*: dapat mengakses semua menu.
  - *Editor*: hanya dapat mengelola konten, tanpa akses ke menu Pengguna dan Pengaturan.
- Urutan data bisa diatur dengan *drag & drop*, tersedia pencarian global, dan sidebar bisa diciutkan.

## Kebutuhan

- PHP **8.3+** dengan ekstensi `intl`, `gd`, `zip`, `pdo_sqlite` atau `pdo_mysql`
- Composer 2
- Node.js **20+** dan npm, untuk build aset (cukup di komputer pengembang)
- Database: SQLite (bawaan), MySQL/MariaDB, atau PostgreSQL

## Instalasi (lokal)

```bash
git clone <url-repo> web-sekolah
cd web-sekolah
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Setelah itu buka:
- Situs: http://localhost:8000
- Admin: http://localhost:8000/admin
  - Email: `admin@sekolah.test`
  - Kata sandi: `password`

> ⚠️ **Segera ganti kata sandi admin** setelah login pertama (menu profil di pojok kanan atas). Anda juga bisa menentukan akun awal lewat `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` sebelum menjalankan seeder.

### Tanpa konten contoh

`php artisan migrate --seed` mengisi konten demo (berita, guru, galeri, dan lain-lain) agar tampilan langsung terlihat. Untuk instalasi bersih yang hanya berisi akun admin, pengaturan awal, halaman profil standar, dan kategori, jalankan:

```bash
php artisan migrate --seed --seeder=EssentialSeeder
```

## Memakai MySQL

Ubah bagian berikut di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_sekolah
DB_USERNAME=root
DB_PASSWORD=rahasia
```

Lalu jalankan `php artisan migrate --seed`.

## Deploy ke hosting

> 📘 **Memakai VPS dengan aaPanel?** Ikuti panduan lengkap langkah demi langkah di [docs/INSTALL-AAPANEL.md](docs/INSTALL-AAPANEL.md).

Langkah umum untuk hosting lain:

1. Jalankan `npm run build` di komputer Anda. Folder `public/build` lalu diunggah bersama kode (folder ini tidak ikut di git).
2. Di server, jalankan `composer install --no-dev --optimize-autoloader`.
3. Atur `.env`:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://domain-sekolah.sch.id`
   - kredensial database
4. Jalankan perintah berikut:

   ```bash
   php artisan migrate --force --seed --seeder=EssentialSeeder
   php artisan storage:link
   php artisan optimize
   ```

5. Arahkan *document root* domain ke folder `public/`. Jika memakai cPanel dan document root tidak bisa diubah, buat subdomain atau symlink ke folder `public`.
6. Pastikan folder `storage/` dan `bootstrap/cache/` bisa ditulis oleh web server.

## Panduan singkat admin

| Ingin… | Buka menu |
|---|---|
| Mengganti nama, logo, alamat, dan warna tema | **Sistem › Pengaturan Situs** |
| Menulis berita | **Konten › Berita › Buat** |
| Menambah halaman Sejarah/Kurikulum ke menu | **Konten › Halaman**, isi kolom *Tampilkan di menu* |
| Mengganti gambar besar di beranda | **Media › Slider Beranda** |
| Membuka/menutup banner SPMB | **Pengaturan Situs › tab SPMB** |
| Membaca pesan dari pengunjung | **Kotak Masuk › Pesan Masuk** |
| Menambah akun operator atau editor | **Sistem › Pengguna** |

## Pengembangan

```bash
composer run dev     # server + vite (hot reload) + queue + log
php artisan test     # menjalankan feature test
vendor/bin/pint      # merapikan format kode
```

Struktur utama kode:
- `app/Filament/` — panel admin (resource, halaman pengaturan, widget)
- `app/Http/Controllers/` — situs publik
- `resources/views/` — template Blade
- `resources/css/app.css` — tema Tailwind dan palet warna
- `app/helpers.php` — helper `setting()`, `media_url()`, `rich_content()`, dan lainnya

## Hak Cipta & Lisensi

Hak Cipta © 2026 **kangwendhie**. Seluruh hak dilindungi.

Aplikasi ini berlisensi **proprietary** — bukan perangkat lunak bebas. Dilarang
menyalin, mengubah, mendistribusikan, atau menggunakannya tanpa izin tertulis
dari pemilik. Lihat berkas [`LICENSE`](LICENSE) untuk ketentuan lengkap.

Dikembangkan oleh kangwendhie.
