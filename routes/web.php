<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name(('categories.index'));
    Route::get('/{id}', [CategoryController::class, 'show'])->name('categories.show');;
    Route::get('/create', [CategoryController::class, 'create'])->name(('categories.create'));
    Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::post('/update/{id}', [CategoryController::class, 'update'])->name('categories.update');;
    Route::get('/delete/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

Route::prefix('books')->group(function () {
    Route::get('/', [BookController::class, 'index'])->name('books.index');
    Route::get('/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/store', [BookController::class, 'store'])->name('books.store');
    Route::get('/edit/{id}', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/{id}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/{id}', [BookController::class, 'destroy'])->name('books.destroy');
    Route::get('/{id}', [BookController::class, 'show'])->name('books.show');
});

Route::get('/dashboard', [DashboardController::class, 'index']);
