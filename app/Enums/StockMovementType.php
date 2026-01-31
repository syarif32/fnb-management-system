<?php

namespace App\Enums;

enum StockMovementType: string
{
    case IN = 'in';
    case OUT = 'out';
    case ADJUSTMENT = 'adjustment';
    case DAMAGE = 'damage';
    case RETURN = 'return';

    public function label(): string
    {
        return match($this) {
            self::IN => 'Stock In',
            self::OUT => 'Stock Out',
            self::ADJUSTMENT => 'Adjustment',
            self::DAMAGE => 'Damage/Loss',
            self::RETURN => 'Return',
        };
    }

    public function isPositive(): bool
    {
        return match($this) {
            self::IN, self::RETURN, self::ADJUSTMENT => true,
            self::OUT, self::DAMAGE => false,
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
