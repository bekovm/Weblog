<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/articles', function (){})->name('articles.store');
Route::get('/articles/{id}', function (){})->name('articles.show');
Route::put('/articles/{id}', [ArticleController::class, 'update'])->name('articles.update');
Route::get('/articles/{id}/edit', [ArticleController::class, 'edit'])->name('articles.edit');

Route::redirect('/', '/articles');