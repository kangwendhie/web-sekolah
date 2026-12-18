<?php

/*
 * Web Sekolah — CMS website sekolah.
 *
 * Hak Cipta © 2026 kangwendhie. Seluruh hak dilindungi.
 * Dilarang menyalin, mengubah, atau mendistribusikan tanpa izin tertulis.
 *
 * @author kangwendhie
 */

namespace App\Support;

use FilesystemIterator;
use Illuminate\Support\Carbon;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use Symfony\Component\Process\Process;
use ZipArchive;

/**
 * Membuat, mendaftar, dan menghapus cadangan (backup) situs.
 *
 * Satu berkas .zip berisi: dump basis data + berkas media unggahan
 * (storage/app/public). Kode sumber tidak disertakan karena diambil dari Git.
 * Berkas disimpan di storage/app/backups (di luar folder publik).
 */
class SiteBackup
{
    public static function directory(): string
    {
        $dir = storage_path('app/backups');

        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        return $dir;
    }

    /**
     * Buat satu backup baru. Mengembalikan nama berkasnya.
     */
    public static function create(): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP "zip" belum aktif di server.');
        }

        $dir = static::directory();
        $name = 'backup-'.now()->format('Y-m-d-His').'.zip';
        $zipPath = $dir.'/'.$name;
        $dump = $dir.'/dump-'.uniqid().'.sql';

        try {
            [$dumpName] = static::dumpDatabase($dump);

            $zip = new ZipArchive;
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Tidak dapat membuat berkas zip. Periksa izin folder storage.');
            }

            $zip->addFile($dump, $dumpName);
            static::addMediaFiles($zip);
            $zip->addFromString('BACA-SAYA.txt', static::readme());
            $zip->close();
        } finally {
            if (is_file($dump)) {
                @unlink($dump);
            }
        }

        return $name;
    }

    /**
     * Dump basis data ke $path. Mengembalikan [nama di dalam zip].
     *
     * @return array{0: string}
     */
    protected static function dumpDatabase(string $path): array
    {
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");
        $driver = $config['driver'] ?? null;

        if ($driver === 'sqlite') {
            $source = $config['database'];
            if (! is_file($source) || ! copy($source, $path)) {
                throw new RuntimeException('Gagal menyalin basis data SQLite.');
            }

            return ['database.sqlite'];
        }

        if ($driver === 'mysql' || $driver === 'mariadb') {
            static::dumpMysql($config, $path);

            return ['database.sql'];
        }

        throw new RuntimeException("Backup basis data untuk driver \"{$driver}\" belum didukung.");
    }

    /**
     * @param  array<string, mixed>  $config
     */
    protected static function dumpMysql(array $config, string $path): void
    {
        $cnf = tempnam(sys_get_temp_dir(), 'dbcnf');
        file_put_contents($cnf, sprintf(
            "[client]\nhost=%s\nport=%s\nuser=%s\npassword=%s\n",
            $config['host'] ?? '127.0.0.1',
            $config['port'] ?? 3306,
            $config['username'] ?? 'root',
            $config['password'] ?? '',
        ));
        chmod($cnf, 0600);

        try {
            $command = sprintf(
                '%s --defaults-extra-file=%s --single-transaction --no-tablespaces --skip-comments --default-character-set=utf8mb4 %s > %s',
                escapeshellarg(static::mysqldumpBinary()),
                escapeshellarg($cnf),
                escapeshellarg($config['database']),
                escapeshellarg($path),
            );

            $process = Process::fromShellCommandline($command);
            $process->setTimeout(600);
            $process->run();

            if (! $process->isSuccessful()) {
                $error = trim($process->getErrorOutput()) ?: 'perintah mysqldump gagal.';

                throw new RuntimeException('Gagal membuat dump MySQL: '.$error);
            }
        } finally {
            @unlink($cnf);
        }
    }

    protected static function mysqldumpBinary(): string
    {
        $configured = env('DB_DUMP_PATH');

        $candidates = [];
        if ($configured) {
            $candidates[] = is_dir($configured) ? rtrim($configured, '/').'/mysqldump' : $configured;
        }
        $candidates[] = '/www/server/mysql/bin/mysqldump'; // lokasi umum di aaPanel

        foreach ($candidates as $candidate) {
            if (is_file($candidate) && is_executable($candidate)) {
                return $candidate;
            }
        }

        return 'mysqldump'; // andalkan PATH
    }

    protected static function addMediaFiles(ZipArchive $zip): void
    {
        $base = storage_path('app/public');

        if (! is_dir($base)) {
            return;
        }

        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS),
        );

        foreach ($files as $file) {
            if ($file->isFile()) {
                $relative = ltrim(str_replace($base, '', $file->getPathname()), '/\\');
                $zip->addFile($file->getPathname(), 'media/'.str_replace('\\', '/', $relative));
            }
        }
    }

    protected static function readme(): string
    {
        return implode("\n", [
            'Backup Web Sekolah',
            'Dibuat: '.now()->format('d-m-Y H:i:s'),
            '',
            'Isi berkas ini:',
            '- database.sql / database.sqlite : seluruh isi basis data (konten situs).',
            '- media/ : berkas unggahan dari storage/app/public (logo, foto, dokumen).',
            '',
            'Kode sumber TIDAK disertakan — ambil dari repositori Git.',
            '',
            'Cara memulihkan (ringkas):',
            '1. Pulihkan basis data dari database.sql (MySQL) atau database.sqlite.',
            '2. Salin isi folder media/ ke storage/app/public.',
            '3. Jalankan: php artisan storage:link',
        ])."\n";
    }

    /**
     * Daftar backup, terbaru lebih dulu.
     *
     * @return array<int, array{name: string, size: int, created_at: Carbon}>
     */
    public static function all(): array
    {
        $files = glob(static::directory().'/backup-*.zip') ?: [];

        $backups = array_map(fn ($path) => [
            'name' => basename($path),
            'size' => filesize($path) ?: 0,
            'created_at' => Carbon::createFromTimestamp(filemtime($path)),
        ], $files);

        usort($backups, fn ($a, $b) => $b['created_at'] <=> $a['created_at']);

        return $backups;
    }

    /**
     * Path absolut sebuah backup setelah divalidasi (mencegah path traversal).
     */
    public static function absolutePath(string $name): ?string
    {
        if (! preg_match('/^backup-[0-9-]+\.zip$/', $name)) {
            return null;
        }

        $path = static::directory().'/'.basename($name);

        return is_file($path) ? $path : null;
    }

    public static function delete(string $name): bool
    {
        $path = static::absolutePath($name);

        return $path ? @unlink($path) : false;
    }
}
