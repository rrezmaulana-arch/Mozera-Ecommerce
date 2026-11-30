<?php

namespace App\Modules\Shared\Media;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Menyimpan foto unggahan admin ke public/uploads/{folder} agar langsung bisa diakses
 * tanpa storage:link. Mengembalikan path publik, mis. "/uploads/products/01J....webp".
 */
class ImageUploader
{
    public const RULE = 'image|mimes:jpg,jpeg,png,webp,avif|max:5120';

    public static function store(UploadedFile $file, string $folder): string
    {
        $folder = trim(preg_replace('/[^a-z0-9\-\/]/', '', strtolower($folder)), '/');
        $dir = public_path('uploads/' . $folder);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $name = strtolower((string) Str::ulid()) . '.' . $ext;
        $file->move($dir, $name);

        return '/uploads/' . $folder . '/' . $name;
    }

    /** Hapus file hanya bila berasal dari folder unggahan (aset bawaan /images tidak disentuh). */
    public static function delete(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/uploads/') || str_contains($path, '..')) {
            return;
        }
        $full = public_path(ltrim($path, '/'));
        if (is_file($full)) {
            @unlink($full);
        }
    }

    /** Validasi untuk input URL/path manual: URL penuh atau path lokal /images/... /uploads/... */
    public static function pathRule(): \Closure
    {
        return function (string $attribute, $value, \Closure $fail) {
            if ($value === null || $value === '') {
                return;
            }
            $isLocal = (str_starts_with($value, '/images/') || str_starts_with($value, '/uploads/')) && ! str_contains($value, '..');
            if (! $isLocal && ! filter_var($value, FILTER_VALIDATE_URL)) {
                $fail('Masukkan URL foto (https://...) atau path /images/... — atau unggah file foto.');
            }
        };
    }
}
