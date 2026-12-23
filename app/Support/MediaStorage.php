<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class MediaStorage
{
    /**
     * Resolve stored image value (full URL or local public/storage path) into a renderable URL.
     * Returns null when empty or when a relative path does not exist on disk to prevent 404 requests.
     */
    public static function url(?string $value): ?string
    {
        $path = trim((string) $value);
        if ($path === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $path) === 1) {
            return filter_var($path, FILTER_VALIDATE_URL) ? $path : null;
        }

        $relative = ltrim($path, '/');
        if ($relative === '' || str_contains($relative, '..')) {
            return null;
        }

        if (is_file(public_path($relative))) {
            return asset($relative);
        }

        if (str_starts_with($relative, 'storage/')) {
            $withoutStorage = substr($relative, 8);
            if ($withoutStorage !== '' && is_file(public_path('storage/'.$withoutStorage))) {
                return asset($relative);
            }

            return null;
        }

        if (is_file(public_path('storage/'.$relative))) {
            return asset('storage/'.$relative);
        }

        return null;
    }

    /**
     * Upload an image to persistent storage (Cloudinary when configured, local public disk on non-serverless).
     *
     * @throws ValidationException
     */
    public static function upload(UploadedFile $file, string $subFolder = 'content'): string
    {
        $cloudinary = self::cloudinaryConfig();

        if ($cloudinary !== null) {
            return self::uploadToCloudinary($file, $cloudinary, $subFolder);
        }

        if (self::isServerless()) {
            throw ValidationException::withMessages([
                'image' => 'Upload foto gagal: penyimpanan media persisten (Cloudinary) belum dikonfigurasi di Vercel. Tambahkan CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY, dan CLOUDINARY_API_SECRET (atau CLOUDINARY_URL) pada Environment Variables Vercel lalu redeploy.',
            ]);
        }

        $stored = $file->store('content', 'public');
        if (! is_string($stored) || $stored === '') {
            throw ValidationException::withMessages([
                'image' => 'Gagal menyimpan file gambar ke penyimpanan lokal.',
            ]);
        }

        return $stored;
    }

    /**
     * Delete a previously stored image safely (never throws so admin CRUD is not blocked).
     */
    public static function delete(?string $value): void
    {
        $path = trim((string) $value);
        if ($path === '') {
            return;
        }

        if (preg_match('#^https?://#i', $path) === 1) {
            $cloudinary = self::cloudinaryConfig();
            if ($cloudinary !== null) {
                self::deleteFromCloudinary($path, $cloudinary);
            }

            return;
        }

        $relative = ltrim($path, '/');
        if (str_starts_with($relative, 'storage/')) {
            $relative = substr($relative, 8);
        }

        try {
            if ($relative !== '' && Storage::disk('public')->exists($relative)) {
                Storage::disk('public')->delete($relative);
            }
        } catch (Throwable $exception) {
            Log::warning('Gagal menghapus file gambar lokal lama.', [
                'path' => $path,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    public static function isServerless(): bool
    {
        return (bool) (
            $_ENV['VERCEL']
            ?? $_SERVER['VERCEL']
            ?? getenv('VERCEL')
            ?: $_ENV['AWS_LAMBDA_FUNCTION_NAME']
            ?? $_SERVER['AWS_LAMBDA_FUNCTION_NAME']
            ?? getenv('AWS_LAMBDA_FUNCTION_NAME')
        );
    }

    /**
     * @return array{cloud_name: string, api_key: string, api_secret: string, folder: string}|null
     */
    public static function cloudinaryConfig(): ?array
    {
        $cloudName = trim((string) config('services.cloudinary.cloud_name', ''));
        $apiKey = trim((string) config('services.cloudinary.api_key', ''));
        $apiSecret = trim((string) config('services.cloudinary.api_secret', ''));
        $folder = trim((string) config('services.cloudinary.folder', 'rental-forklift-malang'), '/');

        if ($cloudName === '' || $apiKey === '' || $apiSecret === '') {
            $cloudinaryUrl = trim((string) config('services.cloudinary.url', ''));
            if ($cloudinaryUrl !== '') {
                $parts = parse_url($cloudinaryUrl);
                if (is_array($parts) && ($parts['scheme'] ?? '') === 'cloudinary') {
                    $cloudName = $cloudName !== '' ? $cloudName : trim((string) ($parts['host'] ?? ''));
                    $apiKey = $apiKey !== '' ? $apiKey : urldecode((string) ($parts['user'] ?? ''));
                    $apiSecret = $apiSecret !== '' ? $apiSecret : urldecode((string) ($parts['pass'] ?? ''));
                }
            }
        }

        if ($cloudName === '' || $apiKey === '' || $apiSecret === '') {
            return null;
        }

        return [
            'cloud_name' => $cloudName,
            'api_key' => $apiKey,
            'api_secret' => $apiSecret,
            'folder' => $folder !== '' ? $folder : 'rental-forklift-malang',
        ];
    }

    /**
     * @param  array{cloud_name: string, api_key: string, api_secret: string, folder: string}  $config
     *
     * @throws ValidationException
     */
    private static function uploadToCloudinary(UploadedFile $file, array $config, string $subFolder): string
    {
        $cleanSubFolder = trim($subFolder, '/');
        $targetFolder = $cleanSubFolder !== ''
            ? $config['folder'].'/'.$cleanSubFolder
            : $config['folder'];

        $timestamp = time();
        $signature = sha1("folder={$targetFolder}&timestamp={$timestamp}{$config['api_secret']}");
        $endpoint = "https://api.cloudinary.com/v1_1/{$config['cloud_name']}/image/upload";

        try {
            $contents = file_get_contents($file->getRealPath());
            if ($contents === false) {
                throw new \RuntimeException('File upload sementara tidak dapat dibaca.');
            }

            $response = Http::timeout(25)
                ->attach('file', $contents, $file->getClientOriginalName() ?: 'upload.jpg')
                ->post($endpoint, [
                    'api_key' => $config['api_key'],
                    'timestamp' => $timestamp,
                    'folder' => $targetFolder,
                    'signature' => $signature,
                ]);
        } catch (Throwable $exception) {
            Log::error('Upload gambar ke Cloudinary gagal.', [
                'error' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'image' => 'Upload foto ke Cloudinary gagal: '.$exception->getMessage(),
            ]);
        }

        if (! $response->successful()) {
            $apiMessage = (string) ($response->json('error.message') ?? 'HTTP '.$response->status());
            Log::error('Cloudinary menolak upload gambar.', [
                'status' => $response->status(),
                'message' => $apiMessage,
            ]);

            throw ValidationException::withMessages([
                'image' => 'Upload foto ke Cloudinary ditolak ('.$apiMessage.'). Periksa kembali kredensial Cloudinary di Environment Variables Vercel.',
            ]);
        }

        $secureUrl = trim((string) $response->json('secure_url', ''));
        if ($secureUrl === '' || ! str_starts_with($secureUrl, 'https://')) {
            throw ValidationException::withMessages([
                'image' => 'Upload foto ke Cloudinary tidak mengembalikan URL HTTPS yang valid.',
            ]);
        }

        return $secureUrl;
    }

    /**
     * @param  array{cloud_name: string, api_key: string, api_secret: string, folder: string}  $config
     */
    private static function deleteFromCloudinary(string $url, array $config): void
    {
        $publicId = self::extractCloudinaryPublicId($url, $config['cloud_name']);
        if ($publicId === null) {
            return;
        }

        $timestamp = time();
        $signature = sha1("public_id={$publicId}&timestamp={$timestamp}{$config['api_secret']}");
        $endpoint = "https://api.cloudinary.com/v1_1/{$config['cloud_name']}/image/destroy";

        try {
            Http::timeout(15)->asForm()->post($endpoint, [
                'public_id' => $publicId,
                'api_key' => $config['api_key'],
                'timestamp' => $timestamp,
                'signature' => $signature,
            ]);
        } catch (Throwable $exception) {
            Log::warning('Gagal menghapus gambar lama di Cloudinary.', [
                'public_id' => $publicId,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    private static function extractCloudinaryPublicId(string $url, string $cloudName): ?string
    {
        $parts = parse_url($url);
        if (! is_array($parts)) {
            return null;
        }

        $host = strtolower((string) ($parts['host'] ?? ''));
        $path = (string) ($parts['path'] ?? '');
        if (! str_contains($host, 'cloudinary.com') || ! str_starts_with($path, '/'.$cloudName.'/image/upload/')) {
            return null;
        }

        $afterUpload = substr($path, strlen('/'.$cloudName.'/image/upload/'));
        $afterUpload = preg_replace('#^v\d+/#', '', ltrim($afterUpload, '/')) ?? '';
        $publicId = preg_replace('/\.[^.\/]+$/', '', $afterUpload) ?? '';

        return $publicId !== '' ? $publicId : null;
    }
}
