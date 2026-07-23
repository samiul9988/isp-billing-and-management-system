<?php

namespace App\Enums;

enum DeviceType: string
{
    case Onu = 'onu';
    case Router = 'router';
    case Cable = 'cable';
    case Switch = 'switch';

    public function label(): string
    {
        return match ($this) {
            self::Onu => 'ONU',
            self::Router => 'Router',
            self::Cable => 'Cable',
            self::Switch => 'Switch',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
