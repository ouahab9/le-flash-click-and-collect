<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VapeCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'tabac'],
            [
                'name' => 'Tabac',
                'description' => 'Produits du tabac disponibles au Flash.',
                'icon' => '🚬',
                'active' => true,
            ]
        );

        $items = [];

        $add = function (string $name, string $slug, string $description, float $price) use (&$items): void {
            $items[] = compact('name', 'slug', 'description', 'price');
        };

        foreach ([
            'Pastèque glacée',
            'Myrtille framboise',
            'Citron myrtille acidulé',
            'Ananas glacé',
            'Raisin citron vert',
            'Fraise cerise grenade',
        ] as $flavour) {
            $add(
                'Geek Vape rechargeable - '.$flavour,
                'geek-vape-pack-'.Str::slug($flavour),
                'Pack rechargeable Geek Vape, saveur '.$flavour.'. Recharge associée : 20 mg/ml.',
                18.90
            );
        }

        foreach ([
            'Blueberry Pomegranate Ice',
            'Luv 66',
            'Blueberry Sour Raspberry',
            'Black Dragon Ice',
            'Watermelon Ice',
        ] as $flavour) {
            $slug = Str::slug($flavour);
            $add(
                'JNR rechargeable 20 mg/ml - '.$flavour,
                'jnr-pack-20mg-'.$slug,
                'Pack rechargeable JNR, saveur '.$flavour.'. Recharge associée : 20 mg/ml.',
                19.90
            );
            $add(
                'Recharge JNR 20 mg/ml - '.$flavour,
                'recharge-jnr-20mg-'.$slug,
                'Recharge JNR 20 mg/ml, saveur '.$flavour.'.',
                5.00
            );
        }

        foreach ([
            'Mixed Berries',
            'Peach Berry',
            'Mango Passion Fruit',
        ] as $flavour) {
            $slug = Str::slug($flavour);
            $add(
                'JNR rechargeable 10 mg/ml - '.$flavour,
                'jnr-pack-10mg-'.$slug,
                'Pack rechargeable JNR, saveur '.$flavour.'. Recharge associée : 10 mg/ml.',
                19.90
            );
            $add(
                'Recharge JNR 10 mg/ml - '.$flavour,
                'recharge-jnr-10mg-'.$slug,
                'Recharge JNR 10 mg/ml, saveur '.$flavour.'.',
                5.00
            );
        }

        foreach ($items as $item) {
            $product = Product::firstOrNew(['slug' => $item['slug']]);
            $isNew = ! $product->exists;

            $product->fill([
                'category_id' => $category->id,
                'name' => $item['name'],
                'description' => $item['description'],
                'price' => $item['price'],
                'active' => true,
                'age_restricted' => true,
            ]);

            if ($isNew) {
                $product->stock = 10;
                $product->image = null;
            }

            $product->save();
        }
    }
}
