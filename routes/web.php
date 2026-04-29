<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RegisterController;

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/', function () {
    return view('welcome');
})->name('welcome');



// amdin action 
Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::delete('/admin/{user}', [AdminController::class, 'destroy'])->name('admin.delete');
Route::get('/admin/{user}/edit', [AdminController::class, 'edit'])->name('admin.edit');
Route::put('/admin/{user}', [AdminController::class, 'update'])->name('admin.update');