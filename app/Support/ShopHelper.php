<?php

namespace App\Support;

class ShopHelper
{
    public static function whatsappDigits(): string
    {
        $raw = (string) config('shop.whatsapp_number', '+2290167517450');

        return preg_replace('/\D+/', '', $raw) ?: '2290167517450';
    }

    public static function whatsappDisplay(): string
    {
        $raw = (string) config('shop.whatsapp_number', '+2290167517450');

        if (preg_match('/^\+229(\d{2})(\d{2})(\d{2})(\d{2})(\d{2})$/', $raw, $matches) === 1) {
            return sprintf('+229 %s %s %s %s %s', $matches[1], $matches[2], $matches[3], $matches[4], $matches[5]);
        }

        return $raw;
    }

    public static function whatsappUrl(?string $message = null): string
    {
        $base = 'https://wa.me/'.self::whatsappDigits();

        if ($message === null || trim($message) === '') {
            return $base;
        }

        return $base.'?text='.rawurlencode($message);
    }
}
