<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUrl
{
    public static function resolve(?string $value): string
    {
        $fallback = asset('images/image-placeholder.svg');
        $value = trim((string) $value);

        if ($value === '') {
            return $fallback;
        }

        if (preg_match('#^https?://#i', $value) === 1) {
            return $value;
        }

        // Normalize legacy values before deciding whether they are repo assets
        // or files on the configured media disk. Repeated prefixes have existed
        // in old rows (for example storage/storage/content/... and images/images/...).
        $path = ltrim(str_replace('\\', '/', $value), '/');
        $path = preg_replace('#/+#', '/', $path);
        do {
            $previous = $path;
            $path = preg_replace('#^(?:(?:public|storage)/)+#', '', $path);
            $path = preg_replace('#^(?:images/)+#', 'images/', $path);
        } while ($path !== $previous);

        if (Str::startsWith($path, 'images/')) {
            return is_file(public_path($path)) ? asset($path) : $fallback;
        }

        $disk = config('filesystems.media_disk', 'public');

        $storage = Storage::disk($disk);

        return $storage->exists($path) ? $storage->url($path) : $fallback;
    }
}
