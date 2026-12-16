<?php

use App\Http\Controllers\AdminAssistantAccessController;
use App\Http\Controllers\AssistantProfileController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Support\Facades\Route;

Route::get('/commande', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/commande', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/commande/retour', [CheckoutController::class, 'return'])->name('checkout.return');

Route::get('/apercu-page-accueil', [PublicHomeController::class, 'preview'])->name('home.preview');
Route::put('/admin/assistant/access', [AdminAssistantAccessController::class, 'update'])->name('admin.assistant.access.update');

Route::middleware('auth')->group(function (): void {
    Route::get('/assistant/profile', [AssistantProfileController::class, 'edit'])->name('assistant.profile.edit');
    Route::put('/assistant/profile', [AssistantProfileController::class, 'update'])->name('assistant.profile.update');
    Route::get('/withdrawals/create', [WithdrawalController::class, 'create'])->name('withdrawal.create');
    Route::post('/withdrawals', [WithdrawalController::class, 'store'])->name('withdrawal.store');
});

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/catalogue', [StorefrontController::class, 'catalog'])->name('catalog');
Route::get('/categories/{slug}', [StorefrontController::class, 'category'])->name('category.show');
Route::get('/pieces/{slug}', [StorefrontController::class, 'show'])->name('product.show');

Route::get('/la-maison', [StorefrontController::class, 'maison'])->name('pages.maison');
Route::get('/atelier-entretien', [StorefrontController::class, 'atelier'])->name('pages.atelier');
Route::get('/conciergerie', [StorefrontController::class, 'conciergerie'])->name('pages.conciergerie');
