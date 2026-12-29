<?php

use Illuminate\Support\Facades\Route;
use Modules\Color\Http\Controllers\ColorController;
use Modules\Color\Livewire\ColorManagement;

Route::prefix('/admin')
    ->get('/colors', ColorManagement::class)
    ->name('admin.colors');
