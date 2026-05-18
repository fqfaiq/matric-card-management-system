<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class StudentPhotoStorage
{
    public static function directory(): string
    {
        $directory = config('matric.uploads_path', public_path('uploads'));

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        return $directory;
    }

    /**
     * @return list<string>
     */
    public static function directories(): array
    {
        $directories = [
            self::directory(),
            config('matric.legacy_uploads_path'),
        ];

        return array_values(array_filter(array_unique($directories)));
    }

    public static function store(UploadedFile $file, string $matric): string
    {
        $extension = $file->getClientOriginalExtension() ?: $file->extension();
        $filename = $matric.'_'.time().'.'.$extension;

        $file->move(self::directory(), $filename);

        return $filename;
    }

    public static function resolvePath(string $filename): ?string
    {
        if ($filename === '' || str_contains($filename, '..')) {
            return null;
        }

        foreach (self::directories() as $directory) {
            if (! is_string($directory) || $directory === '') {
                continue;
            }

            $path = $directory.DIRECTORY_SEPARATOR.$filename;

            if (file_exists($path)) {
                return $path;
            }
        }

        return null;
    }

    public static function path(string $filename): string
    {
        return self::resolvePath($filename) ?? self::directory().DIRECTORY_SEPARATOR.$filename;
    }

    public static function exists(string $filename): bool
    {
        return self::resolvePath($filename) !== null;
    }

    public static function url(string $filename): string
    {
        if ($filename !== '' && self::exists($filename)) {
            if (file_exists(public_path('uploads'.DIRECTORY_SEPARATOR.$filename))) {
                return asset('uploads/'.$filename);
            }

            return route('student-photo.show', ['filename' => $filename]);
        }

        if (self::exists('default.png')) {
            return file_exists(public_path('uploads/default.png'))
                ? asset('uploads/default.png')
                : route('student-photo.show', ['filename' => 'default.png']);
        }

        return asset('images/logo-uis-2025.png');
    }
}
