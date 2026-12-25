<?php

namespace App\\Http\\Controllers\\Api;

use App\\Http\\Controllers\\Controller;
use App\\Models\\Category;
use App\\Models\\Product;
use Illuminate\\Http\\JsonResponse;
use Illuminate\\Http\\Request;

class TabletCatalogApiController extends Controller
{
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
                'products' => $category->products->map(fn ($product) => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => (float) $product->price,
                    'stock' => (int) $product->stock,
                    'image' => $product->image,
                    'active' => (bool) $product->active,
                    'age_restricted' => (bool) $product->age_restricted,
                ])->values()->all(),
            ])
            ->values()
            ->all();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function updateStock(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
        ]);

        $product->update(['stock' => $validated['stock']]);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $product->id,
                'stock' => (int) $product->fresh()->stock,
            ],
        ]);
    }
}
