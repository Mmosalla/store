<?php

use Illuminate\Support\Facades\Route;
use Modules\CategoryProperty\Http\Controllers\CategoryPropertyController;

Route::resource('categoryproperties', CategoryPropertyController::class)->names('categoryproperty');
