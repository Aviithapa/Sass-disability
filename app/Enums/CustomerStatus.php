<?php

namespace App\Enums;

enum CustomerStatus : string
{
    case ACTIVE    = 'active';
    case INACTIVE  = 'inactive';
    case SUSPENDED = 'suspended';
    case QUOTED  = 'quoted';

    /**
     * Return all enum values
     */
    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    /**
     * Return all enum labels (optional, for dropdowns)
     */
    public static function labels(): array
    {
        return [
            self::ACTIVE->value    => 'Active',
            self::INACTIVE->value  => 'Inactive',
            self::SUSPENDED->value => 'Suspended',
            self::QUOTED->value  => 'Quoted',
        ];
    }
}
