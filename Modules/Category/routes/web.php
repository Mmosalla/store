<?php

use Illuminate\Support\Facades\Route;
use Modules\Category\Http\Controllers\CategoryController;
use Modules\Category\Livewire\CategoryManagement;

Route::prefix('/admin')
    ->get('/categories', CategoryManagement::class)
    ->name('admin.category-management');
