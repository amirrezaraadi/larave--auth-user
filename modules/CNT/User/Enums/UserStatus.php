<?php

namespace CNT\User\Enums;

enum UserStatus: int
{
    case ACTIVE = 1;
    case INACTIVE = 2;
    case BAN = 3;

    public function name(): string
    {
        return match ($this) {
            self::ACTIVE => 'فعال',
            self::INACTIVE => 'غیرفعال',
            self::BAN => 'بن شده',
        };
    }
    public static function fromValue(int $value): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->value === $value) {
                return $case;
            }
        }
        return null;
    }

    public function colorClass(): string
    {
        return match ($this) {
            self::ACTIVE => 'text-green-600',
            self::INACTIVE => 'text-sky-800',
            self::BAN => 'text-red-600',
        };
    }

}
