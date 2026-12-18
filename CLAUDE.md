# Web Sekolah — catatan untuk agen/kontributor

CMS website sekolah: **Laravel 13 + Filament 5** (panel admin di `/admin`) dan situs publik **Blade + Tailwind CSS v4 + Alpine.js**. Seluruh antarmuka berbahasa Indonesia.

## Struktur
- `app/Filament/Resources/*` — CRUD admin. Resource berkonten panjang memakai halaman List/Create/Edit; yang sederhana memakai `ManageRecords` (modal).
- `app/Filament/Pages/ManageSettings.php` — pengaturan situs (key-value di tabel `settings`, diakses lewat helper `setting('key')`).
- `app/Http/Controllers/*` + `resources/views/**` — situs publik. Layout: `resources/views/components/layouts/app.blade.php` (data menu dari `App\View\Composers\SiteComposer`).
- `app/helpers.php` — `setting()`, `media_url()`, `rich_content()` (render + sanitasi HTML editor), `safe_url()`, `avatar_placeholder()`, `whatsapp_url()`.
- Warna tema: `App\Support\Theme` ↔ blok `[data-theme=...]` di `resources/css/app.css` (kelas `primary-*`).
- Mode pemeliharaan: setting `maintenance_mode`/`maintenance_message`/`maintenance_starts_at`/`maintenance_ends_at`, logika jadwal di `App\Support\Maintenance` (mematikan sendiri setelah jadwal selesai) → `App\Http\Middleware\EnsureSiteIsAvailable` (di-append ke grup `web` pada `bootstrap/app.php`) → view `errors/maintenance.blade.php`. Admin login, `/admin` dan endpoint Livewire (`/livewire-{hash}/update`, Livewire 4 — bukan `/livewire/*`) wajib dikecualikan.
- Backup: `App\Support\SiteBackup` (DB dump + `storage/app/public` → zip di `storage/app/backups`), halaman `app/Filament/Pages/Backup.php`, unduh via `BackupController` (rute `backup.download`, admin-only).

## Aturan
- Tampilkan HTML dari editor hanya lewat `rich_content()`; tautan dari input admin lewat `safe_url()`.
- Konten publik wajib difilter scope `published()`/`active()`.
- Peran: `admin` (semua) dan `editor` (konten saja; `UserResource` & `ManageSettings` dibatasi `canAccess()`).
- Unggahan wajib memakai daftar putih `Fields::IMAGE_TYPES` / `Fields::DOCUMENT_TYPES` (jangan `->image()` saja: itu mengizinkan SVG; jangan FileUpload tanpa `acceptedFileTypes`). `storage/app/public/.htaccess` memblokir eksekusi skrip di folder unggahan — jangan dihapus.
- Header keamanan dipasang global oleh `App\Http\Middleware\SecurityHeaders`. CSP sengaja tanpa `script-src` (Alpine/Livewire butuh `unsafe-eval`).
- Cek hak admin lewat `User::isAdmin()` (sudah mensyaratkan akun aktif).
- Jangan memakai layanan pihak ketiga untuk avatar/gambar (privasi); gunakan `avatar_placeholder()`.
- Proxy: hanya IP Cloudflare yang dipercaya (`App\Support\Cloudflare`, `bootstrap/app.php`; perbarui dengan `php artisan cloudflare:ips`). Jangan `trustProxies(at: '*')`: IP pengunjung bisa dipalsukan dan batas percobaan login/kontak bisa diakali.

## Perintah
- `php artisan test` — feature test (SQLite in-memory).
- `vendor/bin/pint` — format kode.
- `npm run build` — build aset (font Plus Jakarta Sans di-host sendiri saat build).
- `php artisan migrate:fresh --seed` — reset DB dengan konten demo; tambahkan `--seeder=EssentialSeeder` untuk data inti saja (`--seeder` tanpa `--seed` tidak menjalankan seeder).
