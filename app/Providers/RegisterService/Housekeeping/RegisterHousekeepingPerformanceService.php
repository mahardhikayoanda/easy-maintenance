<?php

namespace App\Providers\RegisterService\Housekeeping;

use App\Providers\AppServiceProvider;

class RegisterHousekeepingPerformanceService extends AppServiceProvider
{
    public function register(): void
    {
        $this->registerService('GetHousekeepingPerformanceService', \App\Services\Housekeeping\Report\GetHousekeepingPerformanceService::class);
    }
}