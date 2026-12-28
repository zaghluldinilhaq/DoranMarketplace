<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageStorage
{
    public static function shouldStoreInDatabase(): bool
    {
        return (bool) (
            ($_ENV['VERCEL'] ?? null)
            || ($_SERVER['VERCEL'] ?? null)
            || getenv('VERCEL')
            || filter_var(env('STORE_DB_IMAGES', false), FILTER_VALIDATE_BOOLEAN)
        );
    }

    public static function storeUploaded(UploadedFile $file, string $directory): string
    {
        if (! self::shouldStoreInDatabase()) {
            return $file->store($directory, 'public');
        }

        return self::encodeAsDataUri($file);
    }

    public static function deleteIfLocal(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http') || str_starts_with($path, 'data:') || str_starts_with($path, 'images/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    public static function resolveUrl(?string $path, string $fallbackAsset): string
    {
        if (! $path || str_contains($path, 'lh3.googleusercontent.com/aida/')) {
            return asset($fallbackAsset);
        }

        if (str_starts_with($path, 'data:') || str_starts_with($path, 'http')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }

    private static function encodeAsDataUri(UploadedFile $file): string
    {
        $raw = file_get_contents($file->getRealPath());
        try {
            $mime = $file->getMimeType() ?: $file->getClientMimeType() ?: 'image/jpeg';
        } catch (\Throwable) {
            $mime = $file->getClientMimeType() ?: 'image/jpeg';
        }

        if (! extension_loaded('gd') || $mime === 'image/svg+xml' || $mime === 'image/gif') {
            return 'data:'.$mime.';base64,'.base64_encode($raw);
        }

        $img = @imagecreatefromstring($raw);
        if (! $img) {
            return 'data:'.$mime.';base64,'.base64_encode($raw);
        }

        $width = imagesx($img);
        $height = imagesy($img);
        $maxDim = 1200;

        if ($width > $maxDim || $height > $maxDim) {
            $scale = min($maxDim / $width, $maxDim / $height);
            $newW = max(1, (int) round($width * $scale));
            $newH = max(1, (int) round($height * $scale));
            $resized = imagecreatetruecolor($newW, $newH);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $width, $height);
            imagedestroy($img);
            $img = $resized;
        }

        ob_start();
        if (function_exists('imagewebp')) {
            imagewebp($img, null, 82);
            $outMime = 'image/webp';
        } elseif ($mime === 'image/png') {
            imagesavealpha($img, true);
            imagepng($img, null, 6);
            $outMime = 'image/png';
        } else {
            imagejpeg($img, null, 82);
            $outMime = 'image/jpeg';
        }
        $encoded = ob_get_clean();
        imagedestroy($img);

        if (! $encoded) {
            return 'data:'.$mime.';base64,'.base64_encode($raw);
        }

        return 'data:'.$outMime.';base64,'.base64_encode($encoded);
    }
}
