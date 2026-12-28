<?php

use Illuminate\Support\Facades\Route;
use Modules\Guaranty\Http\Controllers\GuarantyController;

Route::resource('guaranties', GuarantyController::class)->names('guaranty');
