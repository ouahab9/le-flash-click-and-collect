<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class CloudinaryImageService
{
    public function upload(UploadedFile $file): string
    {
        $cloudName = (string) config('services.cloudinary.cloud_name');
        $apiKey = (string) config('services.cloudinary.api_key');
        $apiSecret = (string) config('services.cloudinary.api_secret');

        if ($cloudName === '' || $apiKey === '' || $apiSecret === '') {
            throw new RuntimeException('La configuration Cloudinary est incomplète.');
        }

        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new RuntimeException('Impossible de lire le fichier image.');
        }

        $parameters = [
            'folder' => 'le-flash/products',
            'timestamp' => time(),
        ];

        ksort($parameters);

        $signatureParts = [];

        foreach ($parameters as $key => $value) {
            $signatureParts[] = $key.'='.$value;
        }

        $signature = sha1(implode('&', $signatureParts).$apiSecret);

        $response = Http::attach(
            'file',
            $contents,
            $file->getClientOriginalName()
        )->post(
            "https://api.cloudinary.com/v1_1/{$cloudName}/image/upload",
            [
                ...$parameters,
                'api_key' => $apiKey,
                'signature' => $signature,
            ]
        )->throw();

        $secureUrl = $response->json('secure_url');

        if (! is_string($secureUrl) || $secureUrl === '') {
            throw new RuntimeException('Cloudinary n’a pas retourné d’URL pour cette image.');
        }

        return $secureUrl;
    }
}
