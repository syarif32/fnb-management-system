<?php

namespace App\Enums;

enum UserRole: string
{
    case SUPER_ADMIN = 'super_admin';
    case OWNER = 'owner';
    case MANAGER = 'manager';
    case CASHIER = 'cashier';
    case STAFF = 'staff';
    case CUSTOMER = 'customer';

    public function label(): string
    {
        return match($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::OWNER => 'Owner',
            self::MANAGER => 'Manager',
            self::CASHIER => 'Cashier',
            self::STAFF => 'Staff',
            self::CUSTOMER => 'Customer',
        };
    }

    public function permissions(): array
    {
        return match($this) {
            self::SUPER_ADMIN => ['*'],
            self::OWNER => [
                'view stores',
                'create stores',
                'edit stores',
                'delete stores',
                'view transactions',
                'view reports',
                'manage users',
                'view operational costs',
                'create operational costs',
                'edit operational costs',
            ],
            self::MANAGER => [
                'view stores',
                'edit stores',
                'view transactions',
                'view reports',
                'manage products',
                'view operational costs',
                'create operational costs',
            ],
            self::CASHIER => [
                'view products',
                'create transactions',
                'view own transactions',
                'check attendance',
            ],
            self::STAFF => [
                'check attendance',
            ],
            self::CUSTOMER => [
                'create orders',
                'view own orders',
            ],
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->label()])
            ->toArray();
    }
}
