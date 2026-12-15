<?php

use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/catalogue', [StorefrontController::class, 'catalog'])->name('catalog');
Route::get('/categories/{slug}', [StorefrontController::class, 'category'])->name('category.show');
Route::get('/pieces/{slug}', [StorefrontController::class, 'show'])->name('product.show');

Route::get('/la-maison', [StorefrontController::class, 'maison'])->name('pages.maison');
Route::get('/atelier-entretien', [StorefrontController::class, 'atelier'])->name('pages.atelier');
Route::get('/conciergerie', [StorefrontController::class, 'conciergerie'])->name('pages.conciergerie');
