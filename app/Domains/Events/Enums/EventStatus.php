<?php

namespace App\Domains\Events\Enums;

enum EventStatus: string
{
    case ACTIVE = 'active';
    case PAUSED = 'paused';
    case CANCELLED = 'cancelled';
    case COMPLETED = 'completed';

    public static function all(): array
    {
        return array_map(fn($status) => $status->value, self::cases());
    }

    public static function find(string $status): self
    {
        return self::from($status);
    }
}
