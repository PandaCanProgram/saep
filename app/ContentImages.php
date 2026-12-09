<?php

namespace App;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ContentImages
{
    public function store(UploadedFile $image, string $directory): string
    {
        $path = $image->store($directory, 'public');

        if (! is_string($path)) {
            throw new RuntimeException('The image could not be saved. Please try again.');
        }

        return 'media/'.$path;
    }

    public function delete(?string $path): void
    {
        if ($path !== null && preg_match('#^media/(articles|officers)/[A-Za-z0-9]{40}\.(jpg|jpeg|png|webp)$#', $path)) {
            Storage::disk('public')->delete(substr($path, 6));
        }
    }
}
