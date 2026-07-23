<?php

namespace App\Enums;

enum VoucherStatus: string
{
    case Unused = 'unused';
    case Sold = 'sold';
    case Used = 'used';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Unused => 'Unused',
            self::Sold => 'Sold',
            self::Used => 'Used',
            self::Expired => 'Expired',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
