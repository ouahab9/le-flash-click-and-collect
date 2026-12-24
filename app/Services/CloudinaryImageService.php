<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;

class CloudinaryImageService
{
    private function cloudinary(): Cloudinary
    {
        return new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key' => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
        ]);
    }

    public function upload(UploadedFile $file): string
    {
        $result = $this->cloudinary()
            ->uploadApi()
            ->upload($file->getRealPath(), [
                'folder' => 'le-flash/products',
            ]);

        return $result['secure_url'];
    }
}
