<?php

namespace App\Providers\RegisterService;

use App\Providers\AppServiceProvider;

class RegisterSecurityModService extends AppServiceProvider
{
    public function register(): void
    {
        $this->app->register(\App\Providers\RegisterService\Security\RegisterSiteFeatService::class);
        $this->app->register(\App\Providers\RegisterService\Security\RegisterMasterDataFeatService::class);
        $this->app->register(\App\Providers\RegisterService\Security\RegisterAttendanceFeatService::class);
        $this->app->register(\App\Providers\RegisterService\Security\RegisterSCRVisitorCardService::class);
        $this->app->register(\App\Providers\RegisterService\Security\RegisterSCRVisitorService::class);
        $this->app->register(\App\Providers\RegisterService\Security\RegisterSecurityPerformanceService::class);
        $this->app->register(\App\Providers\RegisterService\Security\RegisterSCRIncidentReportService::class);
    }
}