<?php

namespace App\Domains\Events\Enums;

enum EventCompletionStatus: string
{
    case DRAFT = 'draft';
    case READY_TO_PUBLISH = 'ready_to_publish';
    case PUBLISHED = 'published';

    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Borrador',
            self::READY_TO_PUBLISH => 'Listo para Publicar',
            self::PUBLISHED => 'Publicado',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'bg-gray-100 text-gray-800',
            self::READY_TO_PUBLISH => 'bg-yellow-100 text-yellow-800',
            self::PUBLISHED => 'bg-green-100 text-green-800',
        };
    }
}