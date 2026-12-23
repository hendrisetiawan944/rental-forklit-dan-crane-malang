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

        $path = ltrim(str_replace('\\', '/', $value), '/');
        $path = preg_replace('#/+#', '/', $path);
        $path = preg_replace('#^(storage/)+#', '', $path);
        $path = preg_replace('#^public/#', '', $path);

        if (Str::startsWith($path, 'images/')) {
            return is_file(public_path($path)) ? asset($path) : $fallback;
        }

        $disk = config('filesystems.media_disk', 'public');

        return Storage::disk($disk)->exists($path)
            ? Storage::disk($disk)->url($path)
            : $fallback;
    }
}
