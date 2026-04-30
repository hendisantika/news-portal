<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/category/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/tag/{tag:slug}', [TagController::class, 'show'])->name('tags.show');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
