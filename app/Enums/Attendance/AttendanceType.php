<?php

namespace App\Enums\Attendance;

enum AttendanceType: String
{
    case CHECK_IN = 'check_in';
    case CHECK_OUT = 'check_out';

    public function label(): string
    {
        return match ($this) {
            self::CHECK_IN => 'Masuk',
            self::CHECK_OUT => 'Keluar',
        };
    }
}
