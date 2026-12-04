<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use VercelBlobPhp\Client;
use VercelBlobPhp\CommonCreateBlobOptions;

class BlobStorage
{
    public function upload(UploadedFile $file, string $directory): string
    {
        if ($file->getSize() > 4 * 1024 * 1024 || ! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) {
            throw ValidationException::withMessages(['foto' => 'Foto harus JPEG, PNG, GIF, atau WebP, maksimal 4 MB.']);
        }

        $nama = Str::uuid().'.'.$file->guessExtension();
        $path = trim($directory, '/').'/'.$nama;

        // Tanpa token Vercel Blob (mis. di localhost): simpan ke storage/app/public
        if (! $this->pakaiVercel()) {
            return Storage::disk('public')->putFileAs(trim($directory, '/'), $file, $nama);
        }

        $result = $this->client()->put(
            path: $path,
            content: fopen($file->getRealPath(), 'rb'),
            options: new CommonCreateBlobOptions(
                access: 'public',
                contentType: $file->getMimeType(),
                cacheControlMaxAge: 31536000,
            ),
        );

        return $result->url;
    }

    /** Hapus file lama. URL Blob dihapus lewat Vercel, file lokal dihapus dari disk public. Gagal hapus = dicatat, tidak menggagalkan request. */
    public function hapus(?string $url): void
    {
        if (! $url) {
            return;
        }

        try {
            $host = parse_url($url, PHP_URL_HOST) ?: '';

            // File di Vercel Blob
            if (str_ends_with($host, '.blob.vercel-storage.com')) {
                if ($this->pakaiVercel()) {
                    $this->client()->del([$url]);
                }

                return;
            }

            // File lokal (path relatif di disk public)
            if (! str_starts_with($url, 'http') && str_contains($url, '/') && Storage::disk('public')->exists($url)) {
                Storage::disk('public')->delete($url);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Blob URL dipakai apa adanya. Nilai lama: basename -> public/image (ada di git), path relatif -> lokal (disk public) atau R2. */
    public function url(?string $value): ?string
    {
        if (! $value || str_starts_with($value, 'http')) {
            return $value;
        }

        if (! str_contains($value, '/')) {
            return asset('image/'.$value);
        }

        // File yang diupload ke lokal
        if (Storage::disk('public')->exists($value)) {
            return asset('storage/'.$value);
        }

        $base = rtrim((string) config('filesystems.disks.s3.url'), '/');

        return $base ? $base.'/'.$value : asset('storage/'.$value);
    }

    private function pakaiVercel(): bool
    {
        return filled(config('services.vercel_blob.token')) && class_exists(Client::class);
    }

    private function client(): Client
    {
        return new Client(config('services.vercel_blob.token'));
    }
}