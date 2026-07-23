<?php

namespace App\Enums;

enum OLTProtocol: string
{
    case Telnet = 'telnet';
    case Ssh = 'ssh';
    case Snmp = 'snmp';

    public function label(): string
    {
        return match ($this) {
            self::Telnet => 'Telnet',
            self::Ssh => 'SSH',
            self::Snmp => 'SNMP',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
