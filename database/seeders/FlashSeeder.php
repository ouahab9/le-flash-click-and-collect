<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FlashSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Catégories
        |--------------------------------------------------------------------------
        */

        $categories = [
            [
                'name' => 'Tabac',
                'slug' => 'tabac',
                'description' => 'Produits du tabac disponibles au Flash.',
                'icon' => '🚬',
            ],
            [
                'name' => 'Confiserie',
                'slug' => 'confiserie',
                'description' => 'Bonbons, chewing-gums et petites douceurs.',
                'icon' => '🍬',
            ],
            [
                'name' => 'Boissons',
                'slug' => 'boissons',
                'description' => 'Boissons fraîches et énergisantes.',
                'icon' => '🥤',
            ],
            [
                'name' => 'Presse',
                'slug' => 'presse',
                'description' => 'Journaux et magazines.',
                'icon' => '📰',
            ],
            [
                'name' => 'Jeux',
                'slug' => 'jeux',
                'description' => 'Jeux et produits de loterie disponibles en point de vente.',
                'icon' => '🎟️',
            ],
            [
                'name' => 'Accessoires',
                'slug' => 'accessoires',
                'description' => 'Accessoires disponibles au Flash.',
                'icon' => '🔥',
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::updateOrCreate(
                ['slug' => $categoryData['slug']],
                [
                    'name' => $categoryData['name'],
                    'description' => $categoryData['description'],
                    'icon' => $categoryData['icon'],
                    'active' => true,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Produits
        |--------------------------------------------------------------------------
        */

        $tabac = Category::where('slug', 'tabac')->firstOrFail();
        $confiserie = Category::where('slug', 'confiserie')->firstOrFail();
        $boissons = Category::where('slug', 'boissons')->firstOrFail();
        $accessoires = Category::where('slug', 'accessoires')->firstOrFail();

        $products = [
            [
                'category_id' => $tabac->id,
                'name' => 'Produit tabac - Exemple',
                'slug' => 'produit-tabac-exemple',
                'description' => 'Produit de démonstration à remplacer par le produit réel.',
                'price' => 10.00,
                'stock' => 20,
                'image' => null,
                'active' => true,
                'age_restricted' => true,
            ],
            [
                'category_id' => $confiserie->id,
                'name' => 'Chewing-gum',
                'slug' => 'chewing-gum',
                'description' => 'Chewing-gum.',
                'price' => 1.50,
                'stock' => 30,
                'image' => 'https://www.protabac.fr/cache/images/product/6d1696bee7835dd96f75f90fc20b01bf-613882hollywoodregularchlorophylle11tetui-copie-37378.png',
                'active' => true,
                'age_restricted' => false,
            ],
            [
                'category_id' => $confiserie->id,
                'name' => 'Bonbons',
                'slug' => 'bonbons',
                'description' => 'Sachet de bonbons.',
                'price' => 2.50,
                'stock' => 25,
                'image' => 'https://i5.walmartimages.com/seo/Candy-Chocolate-Assorted-Variety-Pack-Snickers-Skittles-Twix-Kit-Kat-Milky-Way-Sour-Patch-Kids-Hershey-s-Air-Heads-More-Stocking-Stuffers-Individuall_a65ae707-7404-4e04-a431-16c848171876.3c35c493e9cbad3ae68683c0f5542c9d.png?odnBg=FFFFFF&odnHeight=640&odnWidth=640',
                'active' => true,
                'age_restricted' => false,
            ],
            [
                'category_id' => $boissons->id,
                'name' => 'Boisson fraîche',
                'slug' => 'boisson-fraiche',
                'description' => 'Boisson fraîche.',
                'price' => 2.00,
                'stock' => 20,
                'image' => null,
                'active' => true,
                'age_restricted' => false,
            ],
            [
                'category_id' => $boissons->id,
                'name' => 'Boisson énergisante',
                'slug' => 'boisson-energisante',
                'description' => 'Boisson énergisante.',
                'price' => 3.00,
                'stock' => 20,
                'image' => null,
                'active' => true,
                'age_restricted' => false,
            ],
            [
                'category_id' => $accessoires->id,
                'name' => 'Briquet',
                'slug' => 'briquet',
                'description' => 'Briquet.',
                'price' => 2.50,
                'stock' => 15,
                'image' => 'https://cdn.shopify.com/s/files/1/0570/0088/6345/products/BICJ3StandardLighter-YellowFront_6f201a5f-2ace-4c4d-be19-23bc33b9000b.jpg?v=1651111269',
                'active' => true,
                'age_restricted' => false,
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Packs rechargeables et recharges
        |--------------------------------------------------------------------------
        */

        $vapeProducts = [];

        $addVapeProduct = function (string $name, string $slug, string $description, float $price, string $image) use (&$vapeProducts, $tabac): void {
            $vapeProducts[] = [
                'category_id' => $tabac->id,
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'price' => $price,
                'stock' => 10,
                'image' => $image,
                'active' => true,
                'age_restricted' => true,
            ];
        };

        $geekVapeFlavours = [
            'Pasteque glacee',
            'Myrtille framboise',
            'Citron myrtille acidule',
            'Ananas glace',
            'Raisin citron vert',
            'Fraise cerise grenade',
        ];

        foreach ($geekVapeFlavours as $flavour) {
            $addVapeProduct(
                'Geek Vape rechargeable - '.$flavour,
                'geek-vape-pack-'.Str::slug($flavour),
                'Pack rechargeable Geek Vape, saveur '.$flavour.'. Recharge associee : 20 mg/ml.',
                18.90,
                'https://klops.fr/24391-super_large/kit-force-geekvape-pod-3200mah-80w-polyvalent-mtl-rdl-dl.jpg'
            );
        }

        $jnrTwentyMgFlavours = [
            'Blueberry Pomegranate Ice',
            'Luv 66',
            'Blueberry Sour Raspberry',
            'Black Dragon Ice',
            'Watermelon Ice',
        ];

        foreach ($jnrTwentyMgFlavours as $flavour) {
            $addVapeProduct(
                'JNR rechargeable 20 mg/ml - '.$flavour,
                'jnr-pack-20mg-'.Str::slug($flavour),
                'Pack rechargeable JNR, saveur '.$flavour.'. Recharge associee : 20 mg/ml.',
                19.90,
                'https://cdn.jnr-vape.net/2026/03/JNR-FALCON-X-18000-puffs.jpg'
            );

            $addVapeProduct(
                'Recharge JNR 20 mg/ml - '.$flavour,
                'recharge-jnr-20mg-'.Str::slug($flavour),
                'Recharge JNR 20 mg/ml, saveur '.$flavour.'.',
                5.00,
                'https://www.promoliquide.fr/modules/ph_simpleblog/featured/73.png'
            );
        }

        $jnrTenMgFlavours = [
            'Mixed Berries',
            'Peach Berry',
            'Mango Passion Fruit',
        ];

        foreach ($jnrTenMgFlavours as $flavour) {
            $addVapeProduct(
                'JNR rechargeable 10 mg/ml - '.$flavour,
                'jnr-pack-10mg-'.Str::slug($flavour),
                'Pack rechargeable JNR, saveur '.$flavour.'. Recharge associee : 10 mg/ml.',
                19.90,
                'https://cdn.jnr-vape.net/2026/03/JNR-FALCON-X-18000-puffs.jpg'
            );

            $addVapeProduct(
                'Recharge JNR 10 mg/ml - '.$flavour,
                'recharge-jnr-10mg-'.Str::slug($flavour),
                'Recharge JNR 10 mg/ml, saveur '.$flavour.'.',
                5.00,
                'https://www.promoliquide.fr/modules/ph_simpleblog/featured/73.png'
            );
        }

        $products = array_merge($products, $vapeProducts);

        foreach ($products as $productData) {
            Product::updateOrCreate(
                ['slug' => $productData['slug']],
                $productData
            );
        }
    }
}
