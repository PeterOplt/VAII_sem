<?php

namespace App\Services;

use Framework\Http\UploadedFile;

class AvatarStorage
{
    private const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2 MB
    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png'];

    public function validate(?UploadedFile $file): ?string
    {
        if ($file === null) {
            return 'No file uploaded.';
        }

        if (!$file->isOk()) {
            return 'File is damaged.';
        }

        if ($file->getSize() > self::MAX_FILE_SIZE) {
            return 'File size exceeds the maximum limit of 2 MB.';
        }
        $path = $file->getFileTempPath();
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realType = $finfo->file($path);
        if (!in_array($realType, self::ALLOWED_MIME_TYPES, true)) {
            return 'Invalid file type. Only JPEG and PNG are allowed.';
        }
        return null; // No errors
    }
}