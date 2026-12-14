<?php

use App\Http\Controllers\AdminAssistantAccessController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AssistantProfileController;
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
// Routes Admin
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');
    Route::put('/assistant/access', [AdminAssistantAccessController::class, 'update'])->name('admin.assistant.access.update');
});

// Routes Assistant
Route::middleware('auth')->prefix('assistant')->group(function () {
    Route::get('/profile', [AssistantProfileController::class, 'edit'])->name('assistant.profile.edit');
    Route::put('/profile', [AssistantProfileController::class, 'update'])->name('assistant.profile.update');
});
