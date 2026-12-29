<?php

use Illuminate\Support\Facades\Route;
use Modules\Guaranty\Http\Controllers\GuarantyController;
use Modules\Guaranty\Livewire\GuarantiesManagement;

Route::prefix('/admin')
    ->get('/guaranties', GuarantiesManagement::class)
    ->name('admin.guaranties');
