<?php

use Illuminate\Support\Facades\Route;
use Modules\CategoryProperty\Http\Controllers\CategoryPropertyController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('categoryproperties', CategoryPropertyController::class)->names('categoryproperty');
});
