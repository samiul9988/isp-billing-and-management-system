<?php

namespace App\Enums;

enum CustomerStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Disabled = 'disabled';
    case Discontinue = 'discontinue';
    case Expired = 'expired';
    case FreeCustomer = 'free_customer';
    case Online = 'online';
    case Offline = 'offline';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Inactive => 'Inactive',
            self::Disabled => 'Disabled',
            self::Discontinue => 'Discontinue',
            self::Expired => 'Expired',
            self::FreeCustomer => 'Free Customer',
            self::Online => 'Online',
            self::Offline => 'Offline',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
