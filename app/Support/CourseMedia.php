<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Menyimpan cover dan icon course di public/uploads/courses
 * (tanpa "php artisan storage:link", sama seperti foto participant).
 */
class CourseMedia
{
    public const DIR = 'uploads/courses';

    public static function store(UploadedFile $file): string
    {
        File::ensureDirectoryExists(public_path(self::DIR));

        $name = Str::uuid()->toString() . '.' . ($file->guessExtension() ?: 'jpg');
        $file->move(public_path(self::DIR), $name);

        return self::DIR . '/' . $name;
    }

    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, self::DIR . '/')) {
            File::delete(public_path($path));
        }
    }
}
