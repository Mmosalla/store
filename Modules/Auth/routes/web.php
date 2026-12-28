<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\AuthController;
use Modules\Auth\Livewire\ForgetPassword;
use Modules\Auth\Livewire\Login;
use Modules\Auth\Livewire\Register;

Route::middleware('guest')->group(function () {
    //User Register
    Route::get('/register', Register::class)
        ->name('register');
    //User Login
    Route::get('/login', Login::class)
        ->name('login');
    //User forget Password
    Route::get('/forget_password', ForgetPassword::class)
        ->name('forget-password');
});


// User Logout
Route::middleware('auth')->group(function () {
    Route::get('/logout', function () {
        Auth::logout();
//        return redirect()->route('login');
    });
});


// Better Call Mohsen mmosalla36@gmail.com ❤
