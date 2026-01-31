<?php

namespace App\Enums;

enum OperationalCostType: string
{
    case RAW_MATERIAL = 'raw_material';
    case UTILITY = 'utility';
    case SALARY = 'salary';
    case MAINTENANCE = 'maintenance';
    case MARKETING = 'marketing';
    case OTHER = 'other';

    public function label(): string
    {
        return match($this) {
            self::RAW_MATERIAL => 'Raw Material',
            self::UTILITY => 'Utility',
            self::SALARY => 'Salary',
            self::MAINTENANCE => 'Maintenance',
            self::MARKETING => 'Marketing',
            self::OTHER => 'Other',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::RAW_MATERIAL => 'cube',
            self::UTILITY => 'bolt',
            self::SALARY => 'banknotes',
            self::MAINTENANCE => 'wrench-screwdriver',
            self::MARKETING => 'megaphone',
            self::OTHER => 'ellipsis-horizontal',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::RAW_MATERIAL => '#3B82F6',
            self::UTILITY => '#F59E0B',
            self::SALARY => '#10B981',
            self::MAINTENANCE => '#8B5CF6',
            self::MARKETING => '#EC4899',
            self::OTHER => '#6B7280',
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
