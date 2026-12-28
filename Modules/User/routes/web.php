<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\UserController;
use Modules\User\Livewire\UserManegent;

Route::prefix('/admin')
    ->get('/users', UserManegent::class)
    ->name('admin.users');
