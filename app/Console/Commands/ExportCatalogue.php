<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExportCatalogue extends Command
{
    protected $signature = 'app:export-catalogue';

    protected $description = 'Exporter les catégories et les produits';

    public function handle()
    {
        $catalogue = [
            'categories' => Category::all()->toArray(),
            'products' => Product::all()->toArray(),
        ];

        $path = storage_path('app/catalogue.json');

        File::put(
            $path,
            json_encode($catalogue, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        $this->info('Export terminé !');
        $this->info('Fichier : '.$path);
        $this->info('Catégories : '.count($catalogue['categories']));
        $this->info('Produits : '.count($catalogue['products']));

        return Command::SUCCESS;
    }
}
