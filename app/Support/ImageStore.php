<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * The one place that saves, deletes and addresses pictures.
 *
 * Uploads are stored as "uploads/<folder>/<random name>". Any other path is a
 * file that came with the app (public/images) or an outside address, and is
 * never deleted.
 */
class ImageStore
{
    private const PREFIX = 'uploads/';

    public function put(UploadedFile $file, string $folder): string
    {
        // The random name and the extension come from the file's real contents.
        return self::PREFIX.$file->store($folder, 'uploads');
    }

    public function delete(?string $path): void
    {
        if ($path !== null && Str::startsWith($path, self::PREFIX)) {
            Storage::disk('uploads')->delete(Str::after($path, self::PREFIX));
        }
    }

    public function url(string $path): string
    {
        return Str::startsWith($path, ['http://', 'https://']) ? $path : asset($path);
    }

    /** @return list<mixed> */
    public static function rules(bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'image',
            'mimes:'.implode(',', config('site.uploads.types')),
            'max:'.self::maxKilobytes(),
        ];
    }

    /** PHP has a limit of its own (upload_max_filesize), and the smaller one counts. */
    public static function maxKilobytes(): int
    {
        return min(config('site.uploads.max_kilobytes'), intdiv((int) UploadedFile::getMaxFilesize(), 1024));
    }
}
