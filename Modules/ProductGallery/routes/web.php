<?php

use Illuminate\Support\Facades\Route;
use Modules\ProductGallery\Http\Controllers\ProductGalleryController;

Route::resource('productgalleries', ProductGalleryController::class)->names('productgallery');
