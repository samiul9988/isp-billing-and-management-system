<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Paid = 'paid';
    case Unpaid = 'unpaid';
    case Partial = 'partial';
    case Overdue = 'overdue';

    public function label(): string
    {
        return match ($this) {
            self::Paid => 'Paid',
            self::Unpaid => 'Unpaid',
            self::Partial => 'Partial',
            self::Overdue => 'Overdue',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
