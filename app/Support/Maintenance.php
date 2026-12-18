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

use App\Models\Setting;
use Illuminate\Support\Carbon;
use Throwable;

/**
 * Status mode pemeliharaan situs, termasuk jadwal mulai dan selesai.
 *
 * Mode aktif bila sakelar dinyalakan dan waktu sekarang berada di dalam
 * jadwal (mulai/selesai boleh kosong). Setelah jadwal selesai lewat, mode
 * dimatikan otomatis sehingga situs kembali normal tanpa perlu cron.
 */
class Maintenance
{
    public static function startsAt(): ?Carbon
    {
        return self::parse(setting('maintenance_starts_at'));
    }

    public static function endsAt(): ?Carbon
    {
        return self::parse(setting('maintenance_ends_at'));
    }

    public static function isActive(): bool
    {
        if (! setting('maintenance_mode')) {
            return false;
        }

        $now = now();
        $end = self::endsAt();

        if ($end && $now->gte($end)) {
            // Jadwal sudah berakhir: kembalikan situs ke kondisi normal.
            Setting::setMany([
                'maintenance_mode' => false,
                'maintenance_starts_at' => null,
                'maintenance_ends_at' => null,
            ]);

            return false;
        }

        $start = self::startsAt();

        return ! ($start && $now->lt($start));
    }

    /** Mode sudah dinyalakan tetapi jadwal mulainya belum tiba. */
    public static function isScheduled(): bool
    {
        $start = self::startsAt();

        return (bool) setting('maintenance_mode') && $start !== null && now()->lt($start);
    }

    private static function parse(mixed $value): ?Carbon
    {
        if (blank($value)) {
            return null;
        }

        try {
            return Carbon::parse($value, config('app.timezone'));
        } catch (Throwable) {
            return null;
        }
    }
}
