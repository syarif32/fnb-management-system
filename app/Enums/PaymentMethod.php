<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CASH = 'cash';
    case TRANSFER = 'transfer';
    case QRIS = 'qris';
    case CARD = 'card';
    case EWALLET = 'ewallet';

    public function label(): string
    {
        return match($this) {
            self::CASH => 'Cash',
            self::TRANSFER => 'Bank Transfer',
            self::QRIS => 'QRIS',
            self::CARD => 'Debit/Credit Card',
            self::EWALLET => 'E-Wallet',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::CASH => 'banknotes',
            self::TRANSFER => 'building-library',
            self::QRIS => 'qrcode',
            self::CARD => 'credit-card',
            self::EWALLET => 'device-phone-mobile',
        };
    }

    public function requiresReference(): bool
    {
        return match($this) {
            self::TRANSFER, self::QRIS, self::EWALLET => true,
            default => false,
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
