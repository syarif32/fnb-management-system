<?php

namespace App\Enums;

enum OrderType: string
{
    case DINE_IN = 'dine-in';
    case TAKEAWAY = 'takeaway';
    case DELIVERY = 'delivery';

    public function label(): string
    {
        return match($this) {
            self::DINE_IN => 'Dine In',
            self::TAKEAWAY => 'Takeaway',
            self::DELIVERY => 'Delivery',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::DINE_IN => 'utensils',
            self::TAKEAWAY => 'shopping-bag',
            self::DELIVERY => 'truck',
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
