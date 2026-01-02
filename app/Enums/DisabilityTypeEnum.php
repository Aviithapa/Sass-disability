<?php

namespace App\Enums;

enum DisabilityTypeEnum : string
{
     case NATURE_OF_DISABILITY   = 'nature_of_disability';
     case SEVERITY_OF_DISABILITY = 'severity_of_disability';

    /**
     * Return all enum values
     */
    public static function values(): array
    {
        return [
            self::NATURE_OF_DISABILITY,
            self::SEVERITY_OF_DISABILITY,
        ];
    }
}
