<?php

use Illuminate\Support\Facades\Route;
use Modules\ProductPrice\Http\Controllers\ProductPriceController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('productprices', ProductPriceController::class)->names('productprice');
});
