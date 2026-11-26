<?php

namespace App\Providers\RegisterService\Security;

use App\Providers\AppServiceProvider;

class RegisterAttendanceFeatService extends AppServiceProvider
{
    public function register(): void
    {
        /** Attendance */
        $this->registerService('GetSCRAttendanceService', \App\Services\Security\Attendance\Attendance\GetSCRAttendanceService::class);
        $this->registerService('GetSCRAttendanceReportService', \App\Services\Security\Attendance\Attendance\GetSCRAttendanceReportService::class);
        $this->registerService('GetBulkSCRAttendanceForReportService', \App\Services\Security\Attendance\Attendance\GetBulkSCRAttendanceForReportService::class);
        $this->registerService('StoreSCRAttendanceService', \App\Services\Security\Attendance\Attendance\StoreSCRAttendanceService::class);
        $this->registerService('UpdateSCRAttendanceService', \App\Services\Security\Attendance\Attendance\UpdateSCRAttendanceService::class);
        $this->registerService('DeleteSCRAttendanceService', \App\Services\Security\Attendance\Attendance\DeleteSCRAttendanceService::class);
    }
}