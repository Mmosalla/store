<?php

use Illuminate\Support\Facades\Route;
use Modules\ProductProperty\Http\Controllers\ProductPropertyController;

Route::resource('productproperties', ProductPropertyController::class)->names('productproperty');
