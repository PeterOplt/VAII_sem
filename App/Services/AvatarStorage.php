<?php

namespace App\Services;

use App\Configuration;
use Framework\Http\UploadedFile;

class AvatarStorage
{
    private const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2 MB
    private const ALLOWED_MIME_TYPES = [
        'image/jpeg' => 'jpeg',
        'image/png' => 'png'
    ];

    private function getType(UploadedFile $file): string
    {
        $path = $file->getFileTempPath();
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        return $finfo->file($path);
    }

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
        $realType = $this->getType($file);
        if (!isset(self::ALLOWED_MIME_TYPES[$realType])) {
            return 'Invalid file type. Only JPEG and PNG are allowed.';
        }
        return null; // No errors
    }

    //Očakava predávanie súboru, ktorý už bol validovaný metódou validate()
    public function upload(UploadedFile $file): string
    {
        $type = $this->getType($file);
        $sufix = self::ALLOWED_MIME_TYPES[$type];
        $fileName = bin2hex(random_bytes(16)) . '.' . $sufix;
        $filePath = Configuration::UPLOAD_DIR . 'avatars/' . $fileName;
        if (!$file->store($filePath)) {
            throw new \RuntimeException('Failed to store the uploaded file.');
        }
        return $fileName;
    }
}