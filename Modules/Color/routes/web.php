<?php

use Illuminate\Support\Facades\Route;
use Modules\Color\Http\Controllers\ColorController;

Route::resource('colors', ColorController::class)->names('color');
