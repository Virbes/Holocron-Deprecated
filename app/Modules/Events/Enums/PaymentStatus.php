<?php

namespace App\Modules\Events\Enums;

enum PaymentStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case FAILED = 'failed';
    case REFUNDED = 'refunded';

    public static function all(): array
    {
        return array_map(fn($status) => $status->value, self::cases());
    }

    public static function find(string $status): self
    {
        return self::from($status);
    }
}
