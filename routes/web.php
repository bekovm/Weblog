<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::post('/articles', function (){})->name('items.store');
Route::get('/articles/{id}', function (){})->name('items.show');
Route::put('/articles/{id}', function () {})->name('items.update');

Route::redirect('/', '/articles');