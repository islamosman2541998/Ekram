<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Keeps a lighter WebP copy of uploaded images under attachments/webp.
 * The original file is never changed.
 */
class WebpImage
{
    private const MAX_WIDTH = 1920;
    private const QUALITY = 82;

    public static function pathFor(string $path): string
    {
        return 'attachments/webp/' . preg_replace('~^/?(attachments/)?~', '', $path) . '.webp';
    }

    /**
     * Returns true when a smaller copy was written. Never throws, so an upload cannot fail because of it.
     */
    public static function generate(string $path): bool
    {
        if (!function_exists('imagewebp') || !preg_match('/\.(png|jpe?g)$/i', $path)) {
            return false;
        }

        $image = null;
        try {
            $disk = Storage::disk('public');
            $contents = $disk->get($path);
            $image = $contents ? @imagecreatefromstring($contents) : false;
            if (!$image) {
                return false;
            }

            imagepalettetotruecolor($image);
            if (imagesx($image) > self::MAX_WIDTH) {
                imagealphablending($image, false);
                $image = imagescale($image, self::MAX_WIDTH);
            }
            imagealphablending($image, false);
            imagesavealpha($image, true);

            ob_start();
            $ok = imagewebp($image, null, self::QUALITY);
            $webp = ob_get_clean();

            if (!$ok || !$webp || strlen($webp) >= strlen($contents)) {
                return false;
            }

            return $disk->put(self::pathFor($path), $webp);
        } catch (\Throwable $e) {
            Log::warning('WebP copy failed', ['path' => $path, 'error' => $e->getMessage()]);
            return false;
        }
    }
}
