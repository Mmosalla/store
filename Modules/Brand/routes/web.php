<?php

use Illuminate\Support\Facades\Route;
use Modules\Brand\Http\Controllers\BrandController;
use Modules\Brand\Livewire\Brand;

Route::prefix('/admin')
    ->get('/brands', Brand::class)
    ->name('admin.brand');
