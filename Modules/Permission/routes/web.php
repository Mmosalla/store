<?php

use Illuminate\Support\Facades\Route;
use Modules\Permission\Http\Controllers\PermissionController;

Route::resource('permissions', PermissionController::class)->names('permission');
