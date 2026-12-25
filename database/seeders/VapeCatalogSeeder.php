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

        $geekImage = 'https://klops.fr/24391-super_large/kit-force-geekvape-pod-3200mah-80w-polyvalent-mtl-rdl-dl.jpg';
        $jnrKitImage = 'https://cdn.jnr-vape.net/2026/03/JNR-FALCON-X-18000-puffs.jpg';
        $jnrRefillImage = 'https://www.promoliquide.fr/modules/ph_simpleblog/featured/73.png';

        $add = function (string $name, string $slug, string $description, float $price, string $image) use (&$items): void {
            $items[] = compact('name', 'slug', 'description', 'price', 'image');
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
                18.90,
                $geekImage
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
                19.90,
                $jnrKitImage
            );
            $add(
                'Recharge JNR 20 mg/ml - '.$flavour,
                'recharge-jnr-20mg-'.$slug,
                'Recharge JNR 20 mg/ml, saveur '.$flavour.'.',
                5.00,
                $jnrRefillImage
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
                19.90,
                $jnrKitImage
            );
            $add(
                'Recharge JNR 10 mg/ml - '.$flavour,
                'recharge-jnr-10mg-'.$slug,
                'Recharge JNR 10 mg/ml, saveur '.$flavour.'.',
                5.00,
                $jnrRefillImage
            );
        }

        $dojoKitImages = [
            'fruits-rouges' => 'https://www.levapoteur-discount.fr/50754-large_default/bundle-puff-dojo-blast-15k-fruits-rouges-x2-vaporesso.jpg',
            'peche-glacee' => 'https://joshnoaco.fr/50454-large_default/puff-dojo-blast-15k-dojo-by-vaporesso.jpg',
            'love-66' => 'https://www.wevappy.ch/image/data/PUFF/VAPORESSO/DOJO%2015K/love-66-dojo-blast-15k-vaporesso.jpg',
            'fraise-red-bull' => 'https://joshnoaco.fr/50442-large_default/puff-dojo-blast-15k-dojo-by-vaporesso.jpg',
        ];

        $dojoPodImages = [
            'fruits-rouges' => 'https://www.vapevo.com/cdn/shop/files/pod-vaporesso-dojo-blast-15k-20mg-10ml-fruits-rouges-8.jpg?v=1775523050&width=800',
            'peche-glacee' => 'https://www.vapevo.com/cdn/shop/files/pod-vaporesso-dojo-blast-15k-20mg-10ml-peche-glacee-18.jpg?v=1775523072&width=800',
            'love-66' => 'https://www.vapevo.com/cdn/shop/files/pod-vaporesso-dojo-blast-15k-20mg-10ml-love-66-pastequefraisementhe-14.jpg?v=1775523063&width=800',
            'fraise-red-bull' => 'https://klops.fr/24635-super_large/cartouche-dojo-blast-15k-fraise-red-bull.jpg',
        ];

        $dojoFlavours = [
            'fruits-rouges' => 'Fruits rouges',
            'peche-glacee' => 'Pêche glacée',
            'love-66' => 'Love 66',
            'fraise-red-bull' => 'Fraise Red Bull',
        ];

        foreach ($dojoFlavours as $slug => $flavour) {
            $add(
                'Dojo Blast 15K - '.$flavour,
                'dojo-blast-15k-'.$slug,
                'Kit Dojo Blast 15K Vaporesso, batterie rechargeable et cartouche interchangeable préremplie en 20 mg/ml, saveur '.$flavour.'.',
                17.90,
                $dojoKitImages[$slug]
            );

            $add(
                'Cartouche Dojo Blast 15K 20 mg/ml - '.$flavour,
                'cartouche-dojo-blast-15k-'.$slug,
                'Cartouche de remplacement Dojo Blast 15K préremplie en 20 mg/ml, saveur '.$flavour.'. Vérifier la compatibilité avec la batterie avant utilisation.',
                8.90,
                $dojoPodImages[$slug]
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
                'image' => $item['image'],
            ]);

            if ($isNew) {
                $product->stock = 10;
            }

            $product->save();
        }

        // Photos des anciens produits : les boissons restent inchangées.
        $legacyImages = [
            'chewing-gum' => 'https://www.protabac.fr/cache/images/product/6d1696bee7835dd96f75f90fc20b01bf-613882hollywoodregularchlorophylle11tetui-copie-37378.png',
            'bonbons' => 'https://i5.walmartimages.com/seo/Candy-Chocolate-Assorted-Variety-Pack-Snickers-Skittles-Twix-Kit-Kat-Milky-Way-Sour-Patch-Kids-Hershey-s-Air-Heads-More-Stocking-Stuffers-Individuall_a65ae707-7404-4e04-a431-16c848171876.3c35c493e9cbad3ae68683c0f5542c9d.png?odnBg=FFFFFF&odnHeight=640&odnWidth=640',
            'briquet' => 'https://cdn.shopify.com/s/files/1/0570/0088/6345/products/BICJ3StandardLighter-YellowFront_6f201a5f-2ace-4c4d-be19-23bc33b9000b.jpg?v=1651111269',
        ];

        foreach ($legacyImages as $slug => $image) {
            Product::where('slug', $slug)->update(['image' => $image]);
        }

        // Photos des références OCB et Rizla+ déjà présentes dans le catalogue.
        // Recherche par nom ou slug pour ne modifier ni le prix ni le stock.
        $paperProductImages = [
            [
                'names' => ['Feuille OCB Slim Virgin'],
                'slugs' => ['feuille-ocb-slim-virgin'],
                'image' => 'https://plantesafumer.com/cdn/shop/files/ocbsflimetfiltres.jpg?v=1741005253',
            ],
            [
                'names' => ['Feuilles slim à rouler OCB', 'Feuilles-slim-a-rouler-ocb'],
                'slugs' => ['feuilles-slim-a-rouler-ocb'],
                'image' => 'https://www.pw-distribution.fr/oscthumb.php?f=jpg&h=&hash=2a147f12158132d057abd4e2f7a128e0&q=95&src=oZ7U2OPOlOXY4M7pmNXpztDS6d3X29Hh3d_Y06HX4N3mzdTV4pvS48rM1-Kbz9vezt7b0dyjypLk3uHV29uS1dGZ3OLS0p_f3s7j0trfmNrY39vKn-ehmaOZlqDZ3NA.&w=',
            ],
            [
                'names' => ['Filtre en stick OCB noir', 'Filtre en stick OCB Noir'],
                'slugs' => ['filtre-en-stick-ocb-noir'],
                'image' => 'https://folium-boutique.fr/4505-large_default/filtres-ocb-extra-slim-en-stick-x-120.jpg',
            ],
            [
                'names' => ['Filtre en stick RizLa+', 'Filtre en stick Rizla+'],
                'slugs' => ['filtre-en-stick-rizla'],
                'image' => 'https://estanclick.es/tienda/3342-thickbox_default/filtros-rizla-ultra-slim-poppatips-57mm-cajita-de-120-filtros.jpg',
            ],
            [
                'names' => ['OCB Regular Double'],
                'slugs' => ['ocb-regular-double'],
                'image' => 'https://cdn1.smkg.fr/images/extra-images/pack-decouverte-feuille-a-rouler-ocb-regular-52876.jpg',
            ],
            [
                'names' => ['OCB Virgin Regular Double'],
                'slugs' => ['ocb-virgin-regular-double'],
                'image' => 'https://www.tonton-smoke.fr/wp-content/uploads/2026/09/ocb-double-virgin-600x600.png',
            ],
        ];

        foreach ($paperProductImages as $paperProduct) {
            Product::query()
                ->where(function ($query) use ($paperProduct): void {
                    $query->whereIn('name', $paperProduct['names'])
                        ->orWhereIn('slug', $paperProduct['slugs']);
                })
                ->update(['image' => $paperProduct['image']]);
        }
    }
}
