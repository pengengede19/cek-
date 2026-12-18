<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

//halaman utama langsugn ke login
Route::get('/', [AuthController::class,'showLogin'],)->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login.process');
Route::post('/logout', [AuthController::class,'logout'])->name('logout');


//protect halaman hanya bisa diakses jika sudah login
Route::middleware('auth')->group(function(){
    Route::resource('products', ProductController::class);
    
});
