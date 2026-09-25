<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait ImageCompressor
{
    /**
     * Kompresi dan simpan foto dengan mempertahankan kualitas HD & rasio aspek
     *
     * @param UploadedFile $file
     * @param string $folder
     * @param int $maxDimension Dimensi maksimum lebar/tinggi (default: 1000px)
     * @param int $quality Kualitas kompresi (default: 85%)
     * @return string Path relatif yang disimpan di disk public
     */
    public function compressAndStoreImage(UploadedFile $file, string $folder = 'warga-photos', int $maxDimension = 1000, int $quality = 85): string
    {
        // Fallback jika ekstensi GD tidak aktif
        if (!extension_loaded('gd') || !function_exists('imagecreatefromstring')) {
            return $file->store($folder, 'public');
        }

        try {
            $rawContent = file_get_contents($file->getRealPath());
            $srcImage = @imagecreatefromstring($rawContent);

            if (!$srcImage) {
                return $file->store($folder, 'public');
            }

            // Auto-rotate berdasarkan EXIF orientation (kamera smartphone)
            if (function_exists('exif_read_data')) {
                $exif = @exif_read_data($file->getRealPath());
                if (!empty($exif['Orientation'])) {
                    switch ($exif['Orientation']) {
                        case 3:
                            $srcImage = imagerotate($srcImage, 180, 0);
                            break;
                        case 6:
                            $srcImage = imagerotate($srcImage, -90, 0);
                            break;
                        case 8:
                            $srcImage = imagerotate($srcImage, 90, 0);
                            break;
                    }
                }
            }

            $origWidth = imagesx($srcImage);
            $origHeight = imagesy($srcImage);

            // Hitung ukuran proporsional (HD batas max dimension)
            $newWidth = $origWidth;
            $newHeight = $origHeight;

            if ($origWidth > $maxDimension || $origHeight > $maxDimension) {
                if ($origWidth >= $origHeight) {
                    $newWidth = $maxDimension;
                    $newHeight = (int) round(($origHeight / $origWidth) * $maxDimension);
                } else {
                    $newHeight = $maxDimension;
                    $newWidth = (int) round(($origWidth / $origHeight) * $maxDimension);
                }
            }

            // Buat canvas truecolor berkualitas tinggi
            $dstImage = imagecreatetruecolor($newWidth, $newHeight);

            // Pertahankan transparansi bila PNG/WebP
            imagealphablending($dstImage, false);
            imagesavealpha($dstImage, true);
            $transparent = imagecolorallocatealpha($dstImage, 255, 255, 255, 127);
            imagefilledrectangle($dstImage, 0, 0, $newWidth, $newHeight, $transparent);

            // Resample dengan interpolasi halus
            imagecopyresampled(
                $dstImage,
                $srcImage,
                0, 0, 0, 0,
                $newWidth,
                $newHeight,
                $origWidth,
                $origHeight
            );

            // Simpan ke buffer dengan format WebP / JPEG HD
            ob_start();
            $filename = Str::random(40);
            if (function_exists('imagewebp')) {
                imagewebp($dstImage, null, $quality);
                $extension = 'webp';
            } else {
                imagejpeg($dstImage, null, $quality);
                $extension = 'jpg';
            }
            $compressedData = ob_get_clean();

            // Hapus resource memory
            imagedestroy($srcImage);
            imagedestroy($dstImage);

            if (!empty($compressedData)) {
                $path = $folder . '/' . $filename . '.' . $extension;
                Storage::disk('public')->put($path, $compressedData);
                return $path;
            }
        } catch (\Throwable $e) {
            // Jika ada kendala, fallback ke penyimpanan standar Laravel
        }

        return $file->store($folder, 'public');
    }
}
