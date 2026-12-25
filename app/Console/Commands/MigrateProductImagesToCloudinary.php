<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\CloudinaryImageService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Throwable;

#[Signature('app:migrate-product-images-to-cloudinary')]
#[Description('Migre les images des produits vers Cloudinary')]
class MigrateProductImagesToCloudinary extends Command
{
    public function handle(CloudinaryImageService $cloudinary): int
    {
        $products = Product::whereNotNull('image')->get();

        $this->info("Produits à vérifier : {$products->count()}");

        $mapping = [];
        $success = 0;
        $errors = 0;

        foreach ($products as $product) {
            // Ne pas renvoyer une image déjà hébergée en ligne.
            if (filter_var($product->image, FILTER_VALIDATE_URL)) {
                $this->line("Déjà en ligne : {$product->name}");

                continue;
            }

            $path = storage_path('app/public/'.$product->image);

            if (! File::exists($path)) {
                $this->error("Fichier introuvable : {$product->name}");
                $errors++;

                continue;
            }

            try {
                $url = $cloudinary->upload(
                    new UploadedFile(
                        $path,
                        basename($path),
                        File::mimeType($path),
                        null,
                        true
                    )
                );

                if (! filter_var($url, FILTER_VALIDATE_URL)) {
                    throw new \RuntimeException('URL Cloudinary invalide.');
                }

                // Mise à jour uniquement après un upload réussi.
                $product->image = $url;
                $product->save();

                $mapping[] = [
                    'id' => $product->id,
                    'image' => $url,
                ];

                $success++;
                $this->info("Image migrée : {$product->name}");
            } catch (Throwable $e) {
                $errors++;
                $this->error("Erreur pour {$product->name} : {$e->getMessage()}");
            }
        }

        File::put(
            storage_path('app/cloudinary-migration.json'),
            json_encode($mapping, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        $this->newLine();
        $this->info("Migration terminée : {$success} réussie(s), {$errors} erreur(s).");
        $this->info('Correspondance enregistrée dans storage/app/cloudinary-migration.json');

        return $errors > 0 ? self::FAILURE : self::SUCCESS;
    }
}
