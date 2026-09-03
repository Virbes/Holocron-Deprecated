<?php

namespace App\Modules\Events\Enums;

enum EventModality: string
{
    case FISICA = 'fisica';
    case VIRTUAL = 'virtual';

    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function asArray(): array
    {
        return [
            ['value' => self::FISICA->value, 'label' => 'Física'],
            ['value' => self::VIRTUAL->value, 'label' => 'Virtual'],
        ];
    }
}
