<?php

namespace App\Enums;

enum LeaveType: string
{
    case Sick = 'sick';
    case Casual = 'casual';
    case Annual = 'annual';
    case Maternity = 'maternity';
    case Paternity = 'paternity';
    case Unpaid = 'unpaid';

    public function label(): string
    {
        return match ($this) {
            self::Sick => 'Sick Leave',
            self::Casual => 'Casual Leave',
            self::Annual => 'Annual Leave',
            self::Maternity => 'Maternity Leave',
            self::Paternity => 'Paternity Leave',
            self::Unpaid => 'Unpaid Leave',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
