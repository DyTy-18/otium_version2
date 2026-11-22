<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Convierte imágenes a WebP con GD, reduciéndolas a un ancho máximo.
 * Si GD no soporta WebP o la imagen no se puede leer, devuelve null
 * y quien llama conserva el archivo original.
 */
class WebpImage
{
    public const MAX_WIDTH = 1600;
    public const QUALITY   = 80;

    public static function supported(): bool
    {
        return function_exists('imagewebp') && function_exists('imagecreatefromstring');
    }

    /** Convierte el contenido binario de una imagen a WebP. */
    public static function encode(string $binary, int $maxWidth = self::MAX_WIDTH, int $quality = self::QUALITY): ?string
    {
        if (! self::supported()) return null;

        $src = @imagecreatefromstring($binary);
        if (! $src) return null;

        $w = imagesx($src);
        $h = imagesy($src);

        if ($w > $maxWidth) {
            $nh  = (int) round($h * $maxWidth / $w);
            $dst = imagecreatetruecolor($maxWidth, $nh);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxWidth, $nh, $w, $h);
            imagedestroy($src);
            $src = $dst;
        } elseif (! imageistruecolor($src)) {
            imagepalettetotruecolor($src);
        }

        ob_start();
        $ok  = imagewebp($src, null, $quality);
        $out = ob_get_clean();
        imagedestroy($src);

        return $ok && $out ? $out : null;
    }

    /**
     * Guarda una imagen subida como WebP en $dir del disco indicado.
     * Si no se puede convertir, la guarda tal cual. Devuelve la ruta relativa.
     */
    public static function storeUpload(UploadedFile $file, string $dir, string $disk): string
    {
        $webp = self::encode(file_get_contents($file->getRealPath()));

        if ($webp === null) {
            return $file->store($dir, $disk);
        }

        $path = trim($dir, '/') . '/' . Str::random(40) . '.webp';
        Storage::disk($disk)->put($path, $webp);

        return $path;
    }
}
