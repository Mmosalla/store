<?php

use Illuminate\Support\Facades\Route;
use Modules\Guaranty\Http\Controllers\GuarantyController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('guaranties', GuarantyController::class)->names('guaranty');
});
