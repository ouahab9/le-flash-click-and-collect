<?php

use App\Http\Controllers\Api\TabletCatalogApiController;
use App\Http\Controllers\Api\TabletOrderApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('tablet.token')->prefix('tablet')->group(function (): void {
    Route::get('/orders', [TabletOrderApiController::class, 'index']);
    Route::patch('/orders/{order}', [TabletOrderApiController::class, 'update'])
        ->whereNumber('order');

    Route::get('/catalog', [TabletCatalogApiController::class, 'index']);
    Route::patch('/catalog/{product}/stock', [TabletCatalogApiController::class, 'updateStock'])
        ->whereNumber('product');
});
