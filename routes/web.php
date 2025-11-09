<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PopularController;
use App\Http\Controllers\WriterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
// Route::get('/category', [CategoryController::class, 'index'])->name('category');
Route::get('/category/{string}', [DetailController::class, 'showCategory'])->name('category.show');
Route::get('/article/{id}', [DetailController::class, 'specific'])->name('article.specific');
Route::get('/writers', [WriterController::class, 'index'])->name('writers');
Route::get('/writers/{id}', [WriterController::class, 'specific'])->name('writers.specific');

Route::get('/about', [AboutUsController::class, 'index'])->name('about');
Route::get('/popular', [PopularController::class, 'index'])->name('popular');