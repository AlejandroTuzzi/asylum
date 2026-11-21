<?php

namespace Database\Seeders\Support;

use App\Support\ImageOptimizer;

/**
 * Genera imágenes abstractas «tipo mural» para ver el diseño hasta que
 * Lucas cargue las fotos reales. Pasan por el mismo optimizador que las subidas.
 */
class Placeholder
{
    protected const PALETTES = [
        [[232, 69, 44], [245, 158, 11], [20, 18, 16], [244, 241, 236]],
        [[14, 116, 144], [250, 204, 21], [236, 72, 153], [24, 24, 27]],
        [[22, 101, 52], [251, 146, 60], [254, 243, 199], [30, 27, 75]],
        [[124, 58, 237], [34, 211, 238], [253, 224, 71], [17, 24, 39]],
        [[190, 18, 60], [56, 189, 248], [250, 250, 249], [41, 37, 36]],
        [[202, 138, 4], [21, 94, 117], [239, 68, 68], [245, 245, 244]],
    ];

    public static function make(string $directory, int $seed, int $width = 1800, int $height = 1200, string $name = 'muestra'): string
    {
        mt_srand($seed);
        $palette = self::PALETTES[$seed % count(self::PALETTES)];

        // Se dibuja chico, se desenfoca y se agranda: manchas suaves de pintura.
        $w = (int) ($width / 6);
        $h = (int) ($height / 6);
        $img = imagecreatetruecolor($w, $h);

        [$a, $b] = [$palette[3], $palette[2]];
        for ($y = 0; $y < $h; $y++) {
            $t = $y / max(1, $h - 1);
            $c = imagecolorallocate($img, (int) ($a[0] + ($b[0] - $a[0]) * $t), (int) ($a[1] + ($b[1] - $a[1]) * $t), (int) ($a[2] + ($b[2] - $a[2]) * $t));
            imageline($img, 0, $y, $w, $y, $c);
        }

        for ($i = 0; $i < 9; $i++) {
            $col = $palette[mt_rand(0, 2)];
            $c = imagecolorallocatealpha($img, $col[0], $col[1], $col[2], mt_rand(10, 60));
            $r = mt_rand((int) ($w * 0.15), (int) ($w * 0.55));
            imagefilledellipse($img, mt_rand(0, $w), mt_rand(0, $h), $r, (int) ($r * mt_rand(70, 130) / 100), $c);
        }

        for ($i = 0; $i < 12; $i++) {
            imagefilter($img, IMG_FILTER_GAUSSIAN_BLUR);
        }

        $big = imagecreatetruecolor($width, $height);
        imagecopyresampled($big, $img, 0, 0, 0, 0, $width, $height, $w, $h);
        imagedestroy($img);

        // Trazos nítidos encima, como líneas de un mural.
        imagesetthickness($big, (int) max(6, $width / 120));
        for ($i = 0; $i < 4; $i++) {
            $col = $palette[mt_rand(0, 3)];
            $c = imagecolorallocatealpha($big, $col[0], $col[1], $col[2], 25);
            $cx = mt_rand(0, $width);
            $cy = mt_rand(0, $height);
            $s = mt_rand((int) ($width * 0.2), (int) ($width * 0.6));
            imagearc($big, $cx, $cy, $s, $s, mt_rand(0, 180), mt_rand(200, 360), $c);
        }

        $tmp = tempnam(sys_get_temp_dir(), 'am') . '.png';
        imagepng($big, $tmp, 6);
        imagedestroy($big);

        $path = app(ImageOptimizer::class)->storeOptimized($tmp, trim($directory, '/') . '/muestras', 'public', $name);
        @unlink($tmp);

        return $path;
    }
}
