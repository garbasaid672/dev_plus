<?php

namespace App\Models;

use App\Jobs\SendOrderStatusWhatsAppJob;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_PAID = 'paid';

    public const PAYMENT_FAILED = 'failed';

    /** @var list<string> */
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'items',
        'total_amount',
        'status',
        'source',
        'message_id',
        'notes',
        'payment_status',
        'payment_method',
        'payment_reference',
        'paid_at',
        'shipping_fee',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    public function updateTotalFromItems(): void
    {
        $total = (float) $this->orderItems()
            ->selectRaw('COALESCE(SUM(quantity * unit_price), 0) as total')
            ->value('total');

        $this->forceFill(['total_amount' => $total])->saveQuietly();
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order): void {
            if (blank($order->order_number)) {
                do {
                    $order->order_number = 'CMD-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
                } while (static::query()->where('order_number', $order->order_number)->exists());
            }
        });

        static::updated(function (Order $order): void {
            if ($order->wasChanged('status')) {
                SendOrderStatusWhatsAppJob::dispatch($order->getKey(), (string) $order->status);
            }
        });
    }
}
