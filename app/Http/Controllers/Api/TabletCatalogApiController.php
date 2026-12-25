<?php

namespace App\\Http\\Controllers\\Api;

use App\\Http\\Controllers\\Controller;
use App\\Models\\Category;
use App\\Models\\Product;
use Illuminate\\Http\\JsonResponse;\nuse Illuminate\\Http\\Request;

class TabletCatalogApiController extends Controller
{
    /**
     * Retourne le catalogue du magasin, y compris les produits inactifs
     * et en rupture afin que l'équipe puisse contrôler le stock.
     */
    public function index(): JsonResponse
    {
        $categories = Category::query()
            ->with(['products' => fn ($query) => $query->orderBy('name')])
            ->orderBy('name')
            ->get()
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'description' => $category->description,
                'active' => (bool) $category->active,
                'products' => $category->products->map(fn (Product $product) => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => (float) $product->price,
                    'stock' => (int) $product->stock,
                    'image' => $product->image,
                    'active' => (bool) $product->active,
                    'age_restricted' => (bool) $product->age_restricted,
                ])->values(),
            ]);

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }
}
