<?php

namespace App\Modules\Events\Enums;

enum EventCategory: string
{
    case VIRTUAL = 'virtual';
    case INFANTIL = 'infantil';
    case JUVENIL = 'juvenil';
    case LIBRE = 'libre';
    case MASTER = 'master';
    case VETERANO = 'veterano';
    case CAPACIDADES_DIFERENTES = 'capacidades_diferentes';
    case RECREATIVA = 'recreativa';

    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function asArray(): array
    {
        return [
            ['value' => self::VIRTUAL->value, 'label' => 'Virtual'],
            ['value' => self::INFANTIL->value, 'label' => 'Infantil'],
            ['value' => self::JUVENIL->value, 'label' => 'Juvenil'],
            ['value' => self::LIBRE->value, 'label' => 'Libre'],
            ['value' => self::MASTER->value, 'label' => 'Máster'],
            ['value' => self::VETERANO->value, 'label' => 'Veterano'],
            ['value' => self::CAPACIDADES_DIFERENTES->value, 'label' => 'Capacidades Diferentes'],
            ['value' => self::RECREATIVA->value, 'label' => 'Recreativa'],
        ];
    }
}