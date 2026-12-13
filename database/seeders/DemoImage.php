<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Storage;

/**
 * Membuat gambar abstrak bergaya "mesh gradient" untuk konten demo,
 * tanpa perlu mengunduh foto dari internet.
 */
class DemoImage
{
    /** @var array<int, array<int, array{int, int, int}>> */
    protected const PALETTES = [
        [[37, 99, 235], [56, 189, 248], [129, 140, 248], [224, 242, 254]],
        [[5, 150, 105], [52, 211, 153], [253, 224, 71], [236, 253, 245]],
        [[219, 39, 119], [251, 146, 60], [250, 204, 21], [255, 241, 242]],
        [[124, 58, 237], [236, 72, 153], [96, 165, 250], [245, 243, 255]],
        [[234, 88, 12], [250, 204, 21], [239, 68, 68], [255, 247, 237]],
        [[13, 148, 136], [59, 130, 246], [167, 243, 208], [240, 253, 250]],
        [[30, 64, 175], [14, 165, 233], [34, 197, 94], [239, 246, 255]],
        [[190, 18, 60], [147, 51, 234], [251, 113, 133], [255, 228, 230]],
    ];

    public static function make(string $path, int $seed, int $width = 1200, int $height = 800): ?string
    {
        // Lewati saat test agar suite tetap cepat; tampilan memakai placeholder.
        if (! function_exists('imagecreatetruecolor') || app()->runningUnitTests()) {
            return null;
        }

        mt_srand($seed);
        $palette = self::PALETTES[$seed % count(self::PALETTES)];

        // Gambar di kanvas kecil, diburamkan, lalu diperbesar bertahap agar gradasinya halus.
        $sw = 160;
        $sh = (int) round($sw * $height / $width);
        $small = imagecreatetruecolor($sw, $sh);
        [$r, $g, $b] = $palette[3];
        imagefill($small, 0, 0, imagecolorallocate($small, $r, $g, $b));

        for ($i = 0; $i < 7; $i++) {
            [$r, $g, $b] = $palette[$i % 3];
            $color = imagecolorallocatealpha($small, $r, $g, $b, mt_rand(20, 60));
            $size = mt_rand((int) ($sw * 0.5), (int) ($sw * 1.1));
            imagefilledellipse($small, mt_rand(-10, $sw + 10), mt_rand(-10, $sh + 10), $size, $size, $color);
        }

        for ($i = 0; $i < 12; $i++) {
            imagefilter($small, IMG_FILTER_GAUSSIAN_BLUR);
        }

        $mw = 480;
        $mh = (int) round($mw * $height / $width);
        $mid = imagecreatetruecolor($mw, $mh);
        imagecopyresampled($mid, $small, 0, 0, 0, 0, $mw, $mh, $sw, $sh);

        for ($i = 0; $i < 6; $i++) {
            imagefilter($mid, IMG_FILTER_GAUSSIAN_BLUR);
        }

        $image = imagecreatetruecolor($width, $height);
        imagecopyresampled($image, $mid, 0, 0, 0, 0, $width, $height, $mw, $mh);
        imagefilter($image, IMG_FILTER_GAUSSIAN_BLUR);

        // Ornamen lingkaran tipis.
        imagesetthickness($image, 3);
        $white = imagecolorallocatealpha($image, 255, 255, 255, 95);
        for ($i = 0; $i < 3; $i++) {
            $d = mt_rand((int) ($height * 0.4), (int) ($height * 1.2));
            imageellipse($image, mt_rand(0, $width), mt_rand(0, $height), $d, $d, $white);
        }

        ob_start();
        imagejpeg($image, null, 85);
        $data = ob_get_clean();

        Storage::disk('public')->put($path, $data);

        return $path;
    }
}
