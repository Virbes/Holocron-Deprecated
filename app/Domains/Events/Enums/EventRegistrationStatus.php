<?php

namespace App\Domains\Events\Enums;

enum EventRegistrationStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
    case CHECKED_IN = 'checked_in';

    public static function all(): array
    {
        return array_map(fn($status) => $status->value, self::cases());
    }

    public static function find(string $status): self
    {
        return self::from($status);
    }
}