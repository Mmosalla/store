<?php

use Illuminate\Support\Facades\Route;
use Modules\ProductProperty\Http\Controllers\ProductPropertyController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('productproperties', ProductPropertyController::class)->names('productproperty');
});
