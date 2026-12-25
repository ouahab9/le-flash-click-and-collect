<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateCatalogueSql extends Command
{
    protected $signature = 'app:generate-catalogue-sql';

    protected $description = 'Générer le fichier SQL du catalogue';

    public function handle()
    {
        $jsonPath = storage_path('app/catalogue.json');

        if (! File::exists($jsonPath)) {
            $this->error('Fichier catalogue.json introuvable.');

            return Command::FAILURE;
        }

        $data = json_decode(File::get($jsonPath), true);

        if (! $data || ! isset($data['categories'], $data['products'])) {
            $this->error('Fichier JSON invalide.');

            return Command::FAILURE;
        }

        $sql = "BEGIN;\n\n";

        foreach ($data['categories'] as $category) {
            $values = [
                $category['id'],
                $this->quote($category['name']),
                $this->quote($category['slug']),
                $this->quote($category['description'] ?? null),
                $this->quote($category['icon'] ?? null),
                $category['active'] ? 'TRUE' : 'FALSE',
                $this->quote($category['created_at'] ?? null),
                $this->quote($category['updated_at'] ?? null),
            ];

            $sql .= 'INSERT INTO categories (id, name, slug, description, icon, active, created_at, updated_at) VALUES ('.
                implode(', ', $values).");\n";
        }

        $sql .= "\n";

        foreach ($data['products'] as $product) {
            $values = [
                $product['id'],
                $product['category_id'],
                $this->quote($product['name']),
                $this->quote($product['slug']),
                $this->quote($product['description'] ?? null),
                $product['price'],
                $product['stock'],
                $this->quote($product['image'] ?? null),
                $product['active'] ? 'TRUE' : 'FALSE',
                $product['age_restricted'] ? 'TRUE' : 'FALSE',
                $this->quote($product['created_at'] ?? null),
                $this->quote($product['updated_at'] ?? null),
            ];

            $sql .= 'INSERT INTO products (id, category_id, name, slug, description, price, stock, image, active, age_restricted, created_at, updated_at) VALUES ('.
                implode(', ', $values).");\n";
        }

        $sql .= "\n";
        $sql .= "SELECT setval('categories_id_seq', COALESCE((SELECT MAX(id) FROM categories), 1));\n";
        $sql .= "SELECT setval('products_id_seq', COALESCE((SELECT MAX(id) FROM products), 1));\n";
        $sql .= "\nCOMMIT;\n";

        $output = storage_path('app/catalogue-import.sql');

        File::put($output, $sql);

        $this->info('Fichier SQL généré avec succès.');
        $this->info('Catégories : '.count($data['categories']));
        $this->info('Produits : '.count($data['products']));
        $this->info('Fichier : '.$output);

        return Command::SUCCESS;
    }

    private function quote(?string $value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        return "'".str_replace("'", "''", $value)."'";
    }
}
