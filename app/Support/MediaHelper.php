<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaHelper
{
    public static function uploadImage(?UploadedFile $file, string $directory, ?string $oldPath = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        if ($oldPath) {
            self::deleteImage($oldPath);
        }

        return $file->store($directory, 'public');
    }

    public static function deleteImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Generate a unique slug for the given Eloquent model.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function uniqueSlug(string $modelClass, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'item';
        $slug = $base;
        $counter = 2;

        while (
            $modelClass::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Parse newline-separated list items into a clean array.
     *
     * @return list<string>
     */
    public static function parseLines(?string $input): array
    {
        if (! $input) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $input) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
    }

    /**
     * Parse "Key: Value" lines into an associative array.
     *
     * @return array<string, string>
     */
    public static function parseKeyValueLines(?string $input): array
    {
        $result = [];

        foreach (self::parseLines($input) as $line) {
            if (str_contains($line, ':')) {
                [$key, $value] = explode(':', $line, 2);
                $key = trim($key);
                $value = trim($value);
                if ($key !== '' && $value !== '') {
                    $result[$key] = $value;
                }
            } else {
                $result[$line] = 'Ya';
            }
        }

        return $result;
    }
}
