# Panduan Instalasi di aaPanel

Panduan ini menjelaskan cara memasang **Web Sekolah** di VPS yang memakai [aaPanel](https://www.aapanel.com), dari server kosong sampai situs berjalan dengan HTTPS.

> Nama menu di aaPanel bisa sedikit berbeda antarversi. Jika ada menu yang tidak ditemukan, cari padanan namanya yang paling mirip.

Di seluruh panduan ini, contoh domain yang dipakai adalah **`sekolah.sch.id`**. Ganti dengan domain Anda.

---

## 0. Persiapan

- **VPS**: Ubuntu 22.04/24.04 atau Debian 12, RAM minimal 1 GB. Disarankan 2 GB agar `npm run build` lancar.
- **Domain**: buat *A record* yang mengarah ke IP VPS, untuk `sekolah.sch.id` dan, jika perlu, `www.sekolah.sch.id`.
- **Akses SSH** sebagai `root`.

## 1. Pasang aaPanel

1. Masuk ke server lewat SSH.
2. Jalankan perintah instalasi dari halaman resmi <https://www.aapanel.com/new/download.html>.
3. Setelah selesai, terminal menampilkan **alamat panel, username, dan password**. Simpan baik-baik.
4. Buka alamat panel tersebut di browser, lalu login.

## 2. Pasang LNMP (Nginx, MySQL, PHP)

Saat pertama login, aaPanel menawarkan paket instalasi. Pilih **LNMP** dengan komponen berikut:

| Komponen | Versi |
|---|---|
| Nginx | versi stabil terbaru |
| MySQL | 8.0 (atau MariaDB 10.11) |
| **PHP** | **8.3** (wajib 8.3 atau lebih baru) |
| phpMyAdmin | opsional |

Pilih **Fast** (lebih cepat) atau **Compiled**, lalu tunggu hingga selesai. Prosesnya bisa memakan waktu 10–30 menit.

> Jika paket tidak muncul otomatis, pasang satu per satu melalui **App Store**.

> **Memakai Apache (LAMP)?** Aplikasi ini juga berjalan di Apache. Perbedaannya hanya di langkah 9: URL rewrite tidak perlu diatur, karena aturannya sudah ada di `public/.htaccess`.

## 3. Atur PHP 8.3

Buka **App Store → PHP-8.3 → Setting**, lalu lakukan tiga hal berikut.

### a. Install extensions

Pasang ekstensi berikut:
- `fileinfo`
- `intl`
- `opcache`
- `redis` (opsional)

> `fileinfo` dan `intl` **wajib**. Tanpa keduanya, unggah gambar dan panel admin Filament tidak akan berjalan.

### b. Disabled functions

Hapus fungsi berikut dari daftar fungsi yang dinonaktifkan:
- `putenv` — dibutuhkan Composer dan Laravel
- `proc_open` — dibutuhkan Composer
- `symlink` — dibutuhkan `php artisan storage:link`

Setelah disimpan, cek dari terminal bahwa ketiganya sudah aktif:

```bash
php -r 'foreach (["putenv","proc_open","symlink"] as $f) echo $f, ": ", function_exists($f) ? "OK" : "MASIH NONAKTIF", PHP_EOL;'
```

Jika masih tertulis `MASIH NONAKTIF`, kemungkinan terminal memakai **versi PHP lain** atau **file php.ini lain**. Cek dengan:

```bash
php -v
```

```bash
php --ini | grep Loaded
```

Lalu ubah *Disabled functions* pada versi PHP yang sesuai dengan hasil perintah tersebut.

### c. Configuration modify / Upload limit

Ubah nilai berikut:

| Opsi | Nilai |
|---|---|
| `upload_max_filesize` | `25M` |
| `post_max_size` | `25M` |
| `memory_limit` | `256M` |
| `max_execution_time` | `120` |

Klik **Save**. PHP akan di-restart otomatis.

> Panel admin mengizinkan unggahan file hingga 20 MB, jadi batas PHP harus sedikit di atas itu.

## 4. Pasang Composer dan Node.js

Buka **Terminal** di aaPanel (atau lewat SSH).

### Cek versi PHP CLI

```bash
php -v
```

Pastikan hasilnya **PHP 8.3.x**. Jika versinya berbeda karena ada beberapa versi PHP terpasang, pilih versi CLI di **Website → PHP CLI version**, atau pakai path lengkap `/www/server/php/83/bin/php` di semua perintah berikutnya.

### Composer

Laravel 13 butuh **Composer 2.2 atau lebih baru**. Composer dari paket `apt` Ubuntu, atau yang terpasang otomatis oleh sebagian panel, sering masih 2.0.x dan **tidak bisa dipakai**. Cek dulu apakah sudah ada Composer di server:

```bash
which -a composer; composer --version
```

Jika muncul versi di bawah 2.2, atau lokasinya `/usr/bin/composer`, hapus dulu yang lama. Bila berasal dari `apt`:

```bash
apt remove -y composer
```

Bila perintah itu menjawab paket tidak terpasang, hapus berkasnya langsung:

```bash
rm -f /usr/bin/composer
```

Lalu pasang Composer terbaru:

```bash
curl -sS https://getcomposer.org/installer | php
```

```bash
mv composer.phar /usr/local/bin/composer && hash -r && composer --version
```

Pastikan versi yang tampil **2.2 atau lebih baru** (saat ini 2.8.x). Ke depannya, perbarui dengan `composer self-update`.

### Node.js

Node.js dipakai untuk build tampilan. Pasang **Node.js 20 LTS atau lebih baru** lewat **App Store → Node.js version manager**, atau pakai NodeSource:

```bash
curl -fsSL https://deb.nodesource.com/setup_22.x | bash - && apt-get install -y nodejs
```

```bash
node -v && npm -v
```

> **Tanpa Node.js di server:** jalankan `npm ci && npm run build` di komputer Anda, lalu unggah folder `public/build` ke server lewat **Files**. Lewati langkah `npm` di bawah.

## 5. Buat Website dan Database

Buka **Website → Add site**, lalu isi:

| Kolom | Isi |
|---|---|
| Domain | `sekolah.sch.id` (tambah `www.sekolah.sch.id` di baris berikutnya) |
| Database | **MySQL**. Catat *nama database, username, dan password* yang dibuat. |
| PHP version | **PHP-8.3** |

Klik **Submit**. aaPanel membuat folder `/www/wwwroot/sekolah.sch.id`.

## 6. Unggah kode

aaPanel mengisi folder situs dengan file bawaan. File ini perlu dihapus dulu agar folder bisa diisi kode:

```bash
cd /www/wwwroot/sekolah.sch.id
```

```bash
chattr -i .user.ini; rm -f .user.ini index.html 404.html .htaccess
```

Ambil kode dari GitHub:

```bash
git clone https://github.com/kangwendhie/web-sekolah.git .
```

> - **Repo privat?** Gunakan *Personal Access Token* GitHub sebagai password saat diminta, atau pasang *deploy key*.
> - **Tanpa git?** Unduh ZIP dari GitHub, unggah lewat **Files**, lalu ekstrak di folder ini.

## 7. Atur file `.env`

```bash
cp .env.example .env
```

```bash
nano .env
```

Ubah baris-baris berikut. Data database diambil dari langkah 5:

```dotenv
APP_NAME="SMA Contoh"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://sekolah.sch.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=user_database
DB_PASSWORD=password_database

# Akun admin pertama (dibuat oleh seeder)
ADMIN_EMAIL=admin@sekolah.sch.id
ADMIN_PASSWORD=ganti-dengan-sandi-kuat
```

Simpan dengan `Ctrl+O`, `Enter`, lalu keluar dengan `Ctrl+X`.

> Tulis `APP_URL` dengan `https://` dan domain yang tepat. Jika diawali `https://`, aplikasi selalu membuat tautan `https`, termasuk saat berada di belakang proxy seperti Cloudflare.

> ⚠️ `APP_DEBUG` **harus `false`** di server publik. Jika `true`, detail error (termasuk sebagian konfigurasi) bisa terlihat oleh pengunjung.

## 8. Install dependensi dan siapkan aplikasi

Jalankan perintah berikut satu per satu dari folder situs.

Pasang dependensi PHP dan buat kunci aplikasi:

```bash
composer install --no-dev --optimize-autoloader
```

```bash
php artisan key:generate --force
```

Build tampilan (lewati jika `public/build` sudah diunggah dari komputer Anda):

```bash
npm ci && npm run build
```

Buat tabel dan data awal. Ini membuat akun admin, pengaturan awal, halaman profil standar, dan kategori berita:

```bash
php artisan migrate --force --seed --seeder=EssentialSeeder
```

> Ingin mencoba dengan **konten demo** (berita, guru, galeri contoh)? Pakai `php artisan migrate --force --seed` sebagai gantinya. Konten demo bisa dihapus dari panel admin kapan saja.

Hubungkan folder unggahan agar gambar bisa tampil:

```bash
php artisan storage:link
```

Optimasi untuk produksi:

```bash
php artisan optimize && php artisan filament:optimize
```

Terakhir, atur kepemilikan file ke user web server (`www`) dan beri izin tulis:

```bash
chown -R www:www /www/wwwroot/sekolah.sch.id
```

```bash
chmod -R 775 storage bootstrap/cache
```

## 9. Atur folder publik dan URL rewrite

Buka **Website → (klik nama situs) → Site directory**:

1. **Running directory**: pilih **`/public`**, lalu klik **Save**.
   > Langkah ini **wajib**. Tanpanya, file rahasia seperti `.env` bisa diakses dari internet.
2. **Anti-XSS attack (open_basedir)**: boleh tetap aktif. Matikan hanya jika muncul error `open_basedir restriction in effect`.

Masih di pengaturan situs, buka **URL rewrite** (khusus **Nginx**; di **Apache** lewati bagian ini, karena aturannya sudah ada di `public/.htaccess`, dan jangan hapus berkas itu):

1. Pilih template **`laravel5`**. Isinya seperti ini:

   ```nginx
   location / {
       try_files $uri $uri/ /index.php$is_args$query_string;
   }
   ```

2. Klik **Save**.

## 10. Pasang SSL (HTTPS)

1. Di pengaturan situs, buka **SSL → Let's Encrypt**.
2. Centang domain, lalu klik **Apply**.
3. Setelah berhasil, aktifkan **Force HTTPS**.

> **Memakai Cloudflare dengan proxy aktif (awan oranye)?** Atur **SSL/TLS → Full (strict)** di Cloudflare. Jangan pakai mode *Flexible*: lalu lintas Cloudflare ke server Anda tidak terenkripsi, dan bisa menyebabkan *redirect loop*, tampilan tanpa CSS, atau login admin tidak berfungsi. Mode Full (strict) butuh sertifikat di server: pasang Let's Encrypt seperti di atas, atau buat **Origin Certificate** di Cloudflare (**SSL/TLS → Origin Server**) lalu tempel di aaPanel (**SSL → Other certificate**).
>
> Aplikasi otomatis membaca **IP asli pengunjung** dari Cloudflare. IP ini dipakai untuk batas percobaan login admin dan form kontak. Jalankan sekali `php artisan cloudflare:ips` agar aplikasi memakai daftar IP Cloudflare terbaru dari situs resmi Cloudflare.

## 11. Selesai: login dan atur situs

1. Buka `https://sekolah.sch.id` untuk melihat situs.
2. Buka `https://sekolah.sch.id/admin`, lalu login dengan `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env`.
3. Di **Sistem → Pengaturan Situs**, isi nama sekolah, logo, alamat, kontak, kepala sekolah, warna tema, dan lain-lain.
4. Setelah login berhasil, **hapus** baris `ADMIN_PASSWORD` dari `.env`. Sandi tetap bisa diganti lewat menu profil di panel admin.

> **Tidak perlu cron atau queue worker.** Aplikasi ini belum memakai jadwal maupun antrean.

---

## Memperbarui aplikasi

Setiap kali ada versi baru di GitHub, jalankan perintah berikut dari folder situs:

```bash
cd /www/wwwroot/sekolah.sch.id
```

```bash
php artisan down
```

```bash
git pull
```

```bash
composer install --no-dev --optimize-autoloader
```

```bash
npm ci && npm run build
```

```bash
php artisan migrate --force
```

```bash
php artisan optimize && php artisan filament:optimize
```

```bash
chown -R www:www . && php artisan up
```

## Mode pemeliharaan & Backup dari panel

Aplikasi menyediakan dua fitur bawaan di panel admin:

- **Mode pemeliharaan** — buka **Sistem → Pengaturan Situs → tab Pemeliharaan**, aktifkan untuk menampilkan halaman "sedang dalam perbaikan" bagi pengunjung. Halaman login (`/admin/login`) dan panel admin tetap bisa dibuka, dan Anda yang sudah login tetap bisa melihat situs (dengan bilah oranye penanda). Isi **Mulai**/**Selesai** untuk menjadwalkan: situs otomatis kembali normal setelah waktu selesai lewat, tanpa perlu cron.
- **Backup** — buka **Sistem → Backup**, klik **Buat Backup Sekarang** untuk membuat satu berkas `.zip` berisi basis data + media (folder `storage/app/public`). Backup bisa diunduh dan dihapus dari halaman itu. Kode sumber tidak disertakan karena diambil dari Git.

> Fitur Backup memakai `mysqldump`. Di aaPanel lokasinya otomatis terdeteksi di `/www/server/mysql/bin`. Jika backup gagal dengan pesan terkait `mysqldump`, isikan lokasinya di `.env`: `DB_DUMP_PATH=/www/server/mysql/bin`, lalu jalankan `php artisan optimize`.

Unduh backup secara berkala dan simpan di luar server. Untuk otomatis, gunakan juga backup bawaan aaPanel di bawah ini.

## Keamanan

Proteksi yang sudah terpasang di aplikasi:

- **Header keamanan** di semua halaman: anti-clickjacking, anti MIME-sniffing, HSTS (bila HTTPS), dan pembatasan fitur browser.
- **Daftar putih unggahan**: gambar hanya JPG/PNG/WebP/GIF; lampiran & unduhan hanya dokumen (PDF, Office, ZIP/RAR, teks) dan gambar. Berkas `.php`, `.html`, `.svg`, dll. ditolak.
- **`storage/app/public/.htaccess`** (Apache): skrip di folder unggahan tidak pernah dijalankan, dan SVG/HTML tidak bisa menjalankan JavaScript. **Jangan hapus berkas ini.**
- Batas percobaan: login admin 5×/menit, form kontak 3×/menit, pencarian 30×/menit per IP (IP asli lewat Cloudflare).
- Cookie sesi hanya lewat HTTPS bila `APP_URL` memakai `https://`. Akun yang dinonaktifkan kehilangan seluruh hak akses.

Yang perlu Anda jaga di server:

- `APP_DEBUG=false` dan `APP_ENV=production` di `.env`.
- **Running directory** situs harus `/public` (langkah 9), agar `.env` dan kode tidak bisa diunduh.
- Periksa berkas mencurigakan yang mungkin sudah terlanjur diunggah sebelum proteksi ini ada (hasil harus kosong):

  ```bash
  find /www/wwwroot/sekolah.com/storage/app/public -type f \( -iname "*.php*" -o -iname "*.phtml" -o -iname "*.phar" -o -iname "*.htm*" -o -iname "*.svg" \)
  ```

- Gunakan kata sandi admin yang kuat dan unik, dan jalankan `composer audit` sesekali untuk mengecek celah pada paket.

## Backup otomatis

Buka **Cron → Add Cron**, lalu buat dua tugas:

| Jenis tugas | Target | Jadwal |
|---|---|---|
| **Backup Site** | situs `sekolah.sch.id` | harian, misalnya 02.00 |
| **Backup Database** | database situs | harian, misalnya 02.30 |

Folder terpenting untuk dibackup:
- `storage/app/public` — semua file yang diunggah dari panel admin
- file `.env`

## Mengatasi masalah

| Gejala | Penyebab dan solusi |
|---|---|
| **500 Server Error** | Lihat `storage/logs/laravel.log`. Paling sering karena izin folder: jalankan ulang `chown -R www:www .` dan `chmod -R 775 storage bootstrap/cache`. |
| **404 di semua halaman kecuali beranda** | URL rewrite belum diatur ke `laravel5` (langkah 9). |
| **Halaman tampil tanpa gaya / CSS** | `public/build` belum ada: jalankan `npm run build`. Jika memakai Cloudflare, pastikan mode SSL **Full (strict)**. |
| **Gambar unggahan tidak muncul** | Link storage belum dibuat: jalankan `php artisan storage:link`. Jika gagal, pastikan `symlink` sudah dihapus dari *Disabled functions*. |
| **Panel admin tanpa gaya / ikon** | Jalankan `php artisan filament:assets`. |
| **Halaman login admin terbuka, tetapi tombol Masuk tidak bereaksi**, halaman hanya memuat ulang, atau email dan sandi muncul di alamat URL | Skrip di halaman tidak berjalan. Dua penyebab yang sering terjadi: (1) **Cloudflare mode Flexible**: tautan dibuat dengan `http://` lalu diblokir browser (*mixed content*). Pastikan `APP_URL` di `.env` diawali `https://`, jalankan `php artisan optimize`, lalu ubah mode SSL Cloudflare ke **Full (strict)** (langkah 10). (2) **Nginx**: blok `location ~ .*\.(js\|css)?$` bawaan aaPanel membuat skrip Livewire 404. Jalankan `php artisan vendor:publish --tag=livewire:assets --force` (sejak versi ini otomatis lewat `composer install`). Jika belum juga, periksa tab **Console** browser (F12) dan matikan **Rocket Loader** Cloudflare. |
| **`composer install` gagal: `Call to undefined function ...putenv()`** atau `proc_open` | Hapus fungsi tersebut dari *Disabled functions* PHP yang dipakai terminal (cek dengan `php --ini`), lalu jalankan ulang (langkah 3b). |
| **`composer install` gagal: `Your lock file does not contain a compatible set of packages` dengan `found composer-runtime-api[2.0.0]`**, sering disertai banyak pesan *Deprecated* | Composer di server terlalu lama. **Jangan** jalankan `composer update`. Ganti Composer dengan versi terbaru (bagian *Composer* di langkah 4), lalu ulangi `composer install`. |
| **Error `could not find driver` atau `intl`** | Ekstensi PHP belum terpasang (langkah 3a). Cek dengan `php -m`. |
| **`open_basedir restriction in effect`** | Matikan *Anti-XSS attack* di **Site directory**. |
| **Gagal unggah file besar** | Naikkan `upload_max_filesize` dan `post_max_size` (langkah 3c). Jika perlu, tambahkan `client_max_body_size 25m;` di **Config file** situs. |
| **Perubahan `.env` tidak berpengaruh** | Konfigurasi ter-cache: jalankan `php artisan optimize`. |
| **Login ditolak: email atau sandi salah**, atau lupa sandi admin | Akun admin dibuat sekali saat seeder pertama kali dijalankan. Mengubah `ADMIN_EMAIL`/`ADMIN_PASSWORD` di `.env` sesudahnya tidak mengubah akun itu. Lihat akun yang ada dengan `php artisan tinker --execute="dump(App\Models\User::pluck('email')->all());"`, lalu buat atau setel ulang admin dengan `php artisan tinker --execute="App\Models\User::updateOrCreate(['email' => 'admin@sekolah.sch.id'], ['name' => 'Administrator', 'password' => 'SandiBaru123', 'role' => 'admin', 'is_active' => true]);"` (ganti email dan sandinya). |
