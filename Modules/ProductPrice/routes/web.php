<?php

use Illuminate\Support\Facades\Route;
use Modules\ProductPrice\Http\Controllers\ProductPriceController;

Route::resource('productprices', ProductPriceController::class)->names('productprice');
