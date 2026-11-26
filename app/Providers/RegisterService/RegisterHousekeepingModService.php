<?php

namespace App\Providers\RegisterService;

use App\Providers\AppServiceProvider;

class RegisterHousekeepingModService extends AppServiceProvider
{
    public function register(): void
    {
        $this->app->register(\App\Providers\RegisterService\Housekeeping\RegisterSiteFeatService::class);
        $this->app->register(\App\Providers\RegisterService\Housekeeping\RegisterMasterDataFeatService::class);
        $this->app->register(\App\Providers\RegisterService\Housekeeping\RegisterAttendanceFeatService::class);
        $this->app->register(\App\Providers\RegisterService\Housekeeping\RegisterHousekeepingPerformanceService::class);
        $this->app->register(\App\Providers\RegisterService\Housekeeping\RegisterHSKIncidentFeatService::class);
    }
}