<?php

namespace App\Enums;

enum BillingType: string
{
    case Prepaid = 'prepaid';
    case Postpaid = 'postpaid';

    public function label(): string
    {
        return match ($this) {
            self::Prepaid => 'Prepaid',
            self::Postpaid => 'Postpaid',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
