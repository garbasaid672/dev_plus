<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Message;
use Filament\Resources\Pages\CreateRecord;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    public function mount(): void
    {
        parent::mount();

        $message = $this->messageFromRequest();

        if ($message !== null) {
            $this->form->fill([
                'message_id' => $message->getKey(),
                'source' => $message->source === 'whatsapp' ? 'whatsapp' : 'manuel',
                'customer_name' => $message->sender_name,
                'customer_email' => $message->sender_email,
                'customer_phone' => $message->source === 'whatsapp' ? $message->conversation_id : null,
                'notes' => $message->body,
                'status' => 'pending',
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $message = $this->messageFromRequest();

        if ($message !== null) {
            $data['message_id'] = $message->getKey();
            $data['source'] = $message->source === 'whatsapp' ? 'whatsapp' : 'manuel';

            if (blank($data['customer_phone'] ?? null) && $message->source === 'whatsapp') {
                $data['customer_phone'] = $message->conversation_id;
            }
        }

        return $data;
    }

    private function messageFromRequest(): ?Message
    {
        $messageId = request()->query('message');

        return is_numeric($messageId) ? Message::find((int) $messageId) : null;
    }
}
