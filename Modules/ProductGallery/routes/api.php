<?php

use Illuminate\Support\Facades\Route;
use Modules\ProductGallery\Http\Controllers\ProductGalleryController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('productgalleries', ProductGalleryController::class)->names('productgallery');
});
