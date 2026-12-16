<?php

use App\Http\Controllers\FedapayWebhookController;
use App\Http\Controllers\IncomingMessageController;
use App\Http\Controllers\WhatsAppWebhookController;
use App\Http\Middleware\VerifyMessageIntegrationToken;
use Illuminate\Support\Facades\Route;

Route::post('/messages/incoming', IncomingMessageController::class)
    ->middleware([VerifyMessageIntegrationToken::class, 'throttle:30,1'])
    ->name('messages.incoming');

Route::get('/whatsapp/webhook', [WhatsAppWebhookController::class, 'verify'])
    ->name('whatsapp.webhook.verify');
Route::post('/whatsapp/webhook', [WhatsAppWebhookController::class, 'receive'])
    ->name('whatsapp.webhook.receive');

Route::post('/payments/webhook', FedapayWebhookController::class)
    ->name('payments.webhook');
