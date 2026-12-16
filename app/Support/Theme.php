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

/**
 * Pilihan warna tema situs publik. Nilainya dipakai sebagai atribut
 * `data-theme` pada <html> dan dipetakan ke palet di resources/css/app.css.
 */
class Theme
{
    /** @return array<string, string> */
    public static function options(): array
    {
        return [
            'blue' => 'Biru (default)',
            'emerald' => 'Hijau Zamrud',
            'teal' => 'Hijau Tosca',
            'indigo' => 'Indigo',
            'violet' => 'Ungu',
            'rose' => 'Merah Mawar',
            'red' => 'Merah',
            'orange' => 'Oranye',
            'amber' => 'Kuning Emas',
            'sky' => 'Biru Langit',
        ];
    }

    public static function current(): string
    {
        $theme = (string) setting('theme_color', 'blue');

        return array_key_exists($theme, static::options()) ? $theme : 'blue';
    }
}
