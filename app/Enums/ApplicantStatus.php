<?php

namespace App\Enums;

enum ApplicantStatus : string
{
    case PENDING    = 'pending';
    case APPROVED   = 'approved';
    case REJECTED   = 'rejected';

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
            self::PENDING->value    => 'Pending',
            self::APPROVED->value   => 'Approved',
            self::REJECTED->value   => 'Rejected',
        ];
    }
}
