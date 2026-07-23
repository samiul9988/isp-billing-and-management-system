<?php

namespace App\Enums;

enum ConnectionType: string
{
    case Pppoe = 'pppoe';
    case Hotspot = 'hotspot';
    case Static = 'static';
    case Dhcp = 'dhcp';

    public function label(): string
    {
        return match ($this) {
            self::Pppoe => 'PPPoE',
            self::Hotspot => 'Hotspot',
            self::Static => 'Static IP',
            self::Dhcp => 'DHCP',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
