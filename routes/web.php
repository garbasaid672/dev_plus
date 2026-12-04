<?php

use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Support\Facades\Route;

Route::get('/', PublicHomeController::class)->name('home');
Route::get('/accueil/apercu', [PublicHomeController::class, 'preview'])
    ->middleware('auth')
    ->name('home.preview');

Route::get('/login', fn () => redirect()->route('filament.admin.auth.login'))->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/retrait', [WithdrawalController::class, 'create'])->name('withdrawal.create');
    Route::post('/retrait', [WithdrawalController::class, 'store'])->name('withdrawal.store');
});
