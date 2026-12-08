<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/articles', function (){})->name('articles.store');
Route::get('/articles/{id}', function (){})->name('articles.show');
Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');

Route::get('/register', [RegisteredUserController::class, 'create'] ); 
Route::post('/register', [RegisteredUserController::class, 'store'] );

Route::redirect('/', '/articles');