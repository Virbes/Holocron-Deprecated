<?php

namespace App\Domains\Events\Enums;

enum EventBranch: string
{
    case VARONIL = 'varonil';
    case FEMENIL = 'femenil';
    case MIXTO = 'mixto';

    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }


    public static function asArray(): array
    {
        return [
            ['value' => self::VARONIL->value, 'label' => 'Varonil'],
            ['value' => self::FEMENIL->value, 'label' => 'Femenil'],
            ['value' => self::MIXTO->value, 'label' => 'Mixto'],
        ];
    }
}