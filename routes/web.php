<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminLoginController;


Route::get('/', [SiteController::class, 'home'])->name('home');

Route::get('/portfolio', [SiteController::class, 'portfolio'])->name('portfolio');

Route::get('/services', [SiteController::class, 'services'])->name('services');

Route::get('/order', [OrderController::class, 'create'])->name('order.create');

Route::post('/order', [OrderController::class, 'store'])->name('order.store');

Route::get('/about', [SiteController::class, 'about'])->name('about');



Route::get('/admin/login', [AdminLoginController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminLoginController::class, 'login'])
    ->name('admin.login.process');




Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('dashboard');

    
    Route::get('/pesanan/{id}', [AdminController::class, 'show'])
        ->name('detail');

   
    Route::post('/pesanan/{id}/kirim-email', [AdminController::class, 'sendEmail'])
        ->name('sendEmail');

   
    Route::patch('/pesanan/{id}/status', [AdminController::class, 'updateStatus'])
        ->name('status');

  
    Route::delete('/pesanan/{id}', [AdminController::class, 'destroy'])
        ->name('destroy');

   
    Route::post('/logout', [AdminLoginController::class, 'logout'])
        ->name('logout');
});