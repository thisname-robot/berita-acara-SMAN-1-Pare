<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageCompressionService
{
    protected ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    public function storeCompressedWebp(UploadedFile $file, string $directory, string $baseFilename): string
    {
        $originalBytes = $file->getSize();
        $mb = $originalBytes / (1024 * 1024);

        if ($mb >= 20) {
            $targetBytes = (int) (1.5 * 1024 * 1024);
            $minQuality = 35;
            $startQuality = 80;
        } elseif ($mb <= 10) {
            $targetBytes = (int) (0.85 * 1024 * 1024);
            $minQuality = 40;
            $startQuality = 82;
        } else {
            $targetBytes = (int) (1.2 * 1024 * 1024);
            $minQuality = 35;
            $startQuality = 80;
        }

        // Resolusi asli dipertahankan karena tidak memanggil resize/scale
        $image = $this->manager->read($file->getRealPath());

        $quality = $startQuality;
        $encodedBinary = null;

        while ($quality >= $minQuality) {
            $binary = (string) $image->toWebp(quality: $quality);
            $encodedBinary = $binary;

            if (strlen($binary) <= $targetBytes) {
                break;
            }

            $quality -= 5;
        }

        $relativePath = trim($directory, '/') . '/' . $baseFilename . '.webp';
        Storage::disk('public')->put($relativePath, $encodedBinary);

        return $relativePath;
    }
}
