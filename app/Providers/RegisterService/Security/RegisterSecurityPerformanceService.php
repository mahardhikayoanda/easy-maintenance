<?php

namespace App\Providers\RegisterService\Security;

use App\Providers\AppServiceProvider;

class RegisterSecurityPerformanceService extends AppServiceProvider
{
    public function register(): void
    {
        $this->registerService('GetSecurityPerformanceService', \App\Services\Security\Report\GetSecurityPerformanceService::class);
    }
}