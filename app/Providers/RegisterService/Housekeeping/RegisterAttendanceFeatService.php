<?php

namespace App\Providers\RegisterService\Housekeeping;

use App\Providers\AppServiceProvider;

class RegisterAttendanceFeatService extends AppServiceProvider
{
    public function register(): void
    {
        /** Attendance */
        $this->registerService('GetHSKAttendanceService', \App\Services\Housekeeping\Attendance\Attendance\GetHSKAttendanceService::class);
        $this->registerService('GetHSKAttendanceReportService', \App\Services\Housekeeping\Attendance\Attendance\GetHSKAttendanceReportService::class);
        $this->registerService('GetAttendanceForHousekeepingService', \App\Services\Housekeeping\Attendance\Attendance\GetAttendanceForHousekeepingService::class);
        $this->registerService('GetBulkHSKAttendanceForReportService', \App\Services\Housekeeping\Attendance\Attendance\GetBulkHSKAttendanceForReportService::class);
        $this->registerService('StoreHSKAttendanceService', \App\Services\Housekeeping\Attendance\Attendance\StoreHSKAttendanceService::class);
        $this->registerService('UpdateHSKAttendanceService', \App\Services\Housekeeping\Attendance\Attendance\UpdateHSKAttendanceService::class);
        $this->registerService('DeleteHSKAttendanceService', \App\Services\Housekeeping\Attendance\Attendance\DeleteHSKAttendanceService::class);
    }
}