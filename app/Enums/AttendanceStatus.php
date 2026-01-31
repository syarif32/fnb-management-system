<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case PRESENT = 'present';
    case LATE = 'late';
    case ABSENT = 'absent';
    case LEAVE = 'leave';
    case SICK = 'sick';
    case EXCUSED = 'excused';

    public function label(): string
    {
        return match($this) {
            self::PRESENT => 'Present',
            self::LATE => 'Late',
            self::ABSENT => 'Absent',
            self::LEAVE => 'On Leave',
            self::SICK => 'Sick',
            self::EXCUSED => 'Excused',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PRESENT => 'green',
            self::LATE => 'yellow',
            self::ABSENT => 'red',
            self::LEAVE => 'blue',
            self::SICK => 'purple',
            self::EXCUSED => 'gray',
        };
    }

    public function isPenalized(): bool
    {
        return match($this) {
            self::LATE, self::ABSENT => true,
            default => false,
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
