<?php

namespace App\Enums;

enum RoleEnum: string
{
    case SUPER_ADMIN = 'Super Admin';
    case ADMIN = 'Admin';
    case USER = 'User';


    /**
     * Priority order based on business rules
     */
    public static function priorityList(): array
    {
        return [self::SUPER_ADMIN, self::ADMIN, self::USER];
    }

    /**
     * Get numeric priority (lower number = higher priority)
     */
    public function priority(): int
    {
        return array_search($this, self::priorityList(), true);
    }

    /**
     * Compare priorities of two roles
     */
    public function higherThan(RoleEnum $other): bool
    {
        return $this->priority() < $other->priority();
    }

    public static function allowedRolesFor(RoleEnum $role): array
    {
        return match ($role) {
            self::SUPER_ADMIN => array_map(fn($r) => $r->value, self::cases()),

            self::ADMIN => [self::ADMIN->value, self::USER->value],

            self::USER => [self::USER->value],

            default => [],
        };
    }

}

