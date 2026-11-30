<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class ImageDataUriService
{
    /**
     * Convertit un fichier image/PDF uploadé en Data URI autonome (persistant en base de données).
     * Réduit la résolution des images via GD si disponible pour limiter la taille en base.
     */
    public static function toDataUri(UploadedFile $file, int $maxWidth = 1000, int $quality = 80): string
    {
        $mime = $file->getMimeType() ?: 'application/octet-stream';
        $raw = file_get_contents($file->getRealPath());

        if ($raw === false) {
            return '';
        }

        if (str_starts_with($mime, 'image/') && $mime !== 'image/svg+xml' && function_exists('imagecreatefromstring')) {
            $src = @imagecreatefromstring($raw);
            if ($src !== false) {
                $width = imagesx($src);
                $height = imagesy($src);

                if ($width > $maxWidth && $width > 0) {
                    $newWidth = $maxWidth;
                    $newHeight = (int) round(($height * $maxWidth) / $width);
                    $resized = imagecreatetruecolor($newWidth, $newHeight);

                    $white = imagecolorallocate($resized, 255, 255, 255);
                    imagefill($resized, 0, 0, $white);
                    imagecopyresampled($resized, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                    imagedestroy($src);
                    $src = $resized;
                }

                ob_start();
                imagejpeg($src, null, $quality);
                $jpegData = ob_get_clean();
                imagedestroy($src);

                if ($jpegData !== false && $jpegData !== '') {
                    return 'data:image/jpeg;base64,' . base64_encode($jpegData);
                }
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($raw);
    }
}
