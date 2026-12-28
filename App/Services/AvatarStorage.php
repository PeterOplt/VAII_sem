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
    private const UPLOAD_DIR = Configuration::UPLOAD_DIR . 'avatars/';

    private function getType(UploadedFile $file): string
    {
        $path = $file->getFileTempPath();
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        return $finfo->file($path);
    }

    public function validate(?UploadedFile $file): ?string
    {
        if ($file === null) {
            return 'Nie je vybraný žiadny súbor.';
        }

        if (!$file->isOk()) {
            return 'Subor sa nepodarilo nahrať. Skúste to znova.';
        }

        if ($file->getSize() > self::MAX_FILE_SIZE) {
            return 'Velkosť súboru presahuje maximálnu povolenú veľkosť 2 MB.';
        }
        $realType = $this->getType($file);
        if (!isset(self::ALLOWED_MIME_TYPES[$realType])) {
            return 'Nepodporovaný formát súboru. Povolené sú len JPEG a PNG obrázky.';
        }
        return null; // No errors
    }

    //Očakava predávanie súboru, ktorý už bol validovaný metódou validate()
    public function upload(UploadedFile $file): string
    {
        $type = $this->getType($file);
        $sufix = self::ALLOWED_MIME_TYPES[$type];
        $fileName = bin2hex(random_bytes(16)) . '.' . $sufix;
        $filePath = self::UPLOAD_DIR . $fileName;
        if (!$file->store($filePath)) {
            throw new \RuntimeException('Nepodarilo sa uložiť súbor na server. Skúste to znova.');
        }
        return $fileName;
    }

    public function delete(string $fileName): void
    {
        $fullPath = self::UPLOAD_DIR . $fileName;
        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }
}