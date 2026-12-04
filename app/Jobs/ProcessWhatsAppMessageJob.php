<?php

namespace App\Jobs;

use App\Models\Message;
use App\Services\GeminiReplyService;
use App\Services\WhatsAppCloudApiException;
use App\Services\WhatsAppCloudApiService;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProcessWhatsAppMessageJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 4;

    public array $backoff = [5, 30, 120];

    public int $timeout = 60;

    public int $uniqueFor = 3600;

    public function __construct(public readonly int $messageId) {}

    public function uniqueId(): string
    {
        return 'whatsapp-message-'.$this->messageId;
    }

    public function handle(
        GeminiReplyService $replyService,
        WhatsAppCloudApiService $whatsApp,
    ): void {
        $message = Message::query()->find($this->messageId);

        if (! $message instanceof Message || $message->whatsapp_sent_at !== null) {
            return;
        }

        if (! is_string($message->conversation_id) || $message->conversation_id === '') {
            return;
        }

        if ($message->status !== Message::STATUS_REPLIED) {
            $message = $replyService->reply($message);
        }

        if (! is_string($message->reply) || trim($message->reply) === '') {
            throw new WhatsAppCloudApiException('No generated reply is available to send.');
        }

        $whatsApp->sendText($message->conversation_id, $message->reply);

        $message->forceFill(['whatsapp_sent_at' => now()])->save();
    }

    public function failed(?Throwable $exception): void
    {
        $message = Message::query()->find($this->messageId);

        if ($message instanceof Message) {
            $message->forceFill([
                'reply_error' => $exception?->getMessage() ?: 'WhatsApp message processing failed.',
            ])->save();
        }

        Log::error('WhatsApp message job reached terminal failure.', [
            'message_id' => $this->messageId,
            'exception' => $exception,
        ]);
    }
}
