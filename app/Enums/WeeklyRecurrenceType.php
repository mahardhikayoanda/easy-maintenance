<?php

namespace App\Enums;

use Carbon\Carbon;

enum WeeklyRecurrenceType: String
{
    case EVERY_MONDAY = 'every_monday';
    case EVERY_TUESDAY = 'every_tuesday';
    case EVERY_WEDNESDAY = 'every_wednesday';
    case EVERY_THURSDAY = 'every_thursday';
    case EVERY_FRIDAY = 'every_friday';
    case EVERY_SATURDAY = 'every_saturday';
    case EVERY_SUNDAY = 'every_sunday';

    // Individual check methods
    public function isEveryMonday(): bool
    {
        return $this === self::EVERY_MONDAY;
    }

    public function isEveryTuesday(): bool
    {
        return $this === self::EVERY_TUESDAY;
    }

    public function isEveryWednesday(): bool
    {
        return $this === self::EVERY_WEDNESDAY;
    }

    public function isEveryThursday(): bool
    {
        return $this === self::EVERY_THURSDAY;
    }

    public function isEveryFriday(): bool
    {
        return $this === self::EVERY_FRIDAY;
    }

    public function isEverySaturday(): bool
    {
        return $this === self::EVERY_SATURDAY;
    }

    public function isEverySunday(): bool
    {
        return $this === self::EVERY_SUNDAY;
    }

    public function label(): string
    {
        return match ($this) {
            self::EVERY_MONDAY => 'Every Monday',
            self::EVERY_TUESDAY => 'Every Tuesday',
            self::EVERY_WEDNESDAY => 'Every Wednesday',
            self::EVERY_THURSDAY => 'Every Thursday',
            self::EVERY_FRIDAY => 'Every Friday',
            self::EVERY_SATURDAY => 'Every Saturday',
            self::EVERY_SUNDAY => 'Every Sunday',
        };
    }

    public function dayCarbonIndex(): int
    {
        return match ($this) {
            self::EVERY_MONDAY => Carbon::MONDAY,
            self::EVERY_TUESDAY => Carbon::TUESDAY,
            self::EVERY_WEDNESDAY => Carbon::WEDNESDAY,
            self::EVERY_THURSDAY => Carbon::THURSDAY,
            self::EVERY_FRIDAY => Carbon::FRIDAY,
            self::EVERY_SATURDAY => Carbon::SATURDAY,
            self::EVERY_SUNDAY => Carbon::SUNDAY,
        };
    }

    public function isoWeekday(): int
    {
        return match ($this) {
            self::EVERY_MONDAY => 1,
            self::EVERY_TUESDAY => 2,
            self::EVERY_WEDNESDAY => 3,
            self::EVERY_THURSDAY => 4,
            self::EVERY_FRIDAY => 5,
            self::EVERY_SATURDAY => 6,
            self::EVERY_SUNDAY => 7,
        };
    }

    public static function options(): array
    {
        return array_map(
            fn($case) => ['value' => $case->value, 'label' => $case->label()],
            self::cases()
        );
    }
}
