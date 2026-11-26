<?php

namespace App\Providers\RegisterService;

use App\Providers\AppServiceProvider;

class RegisterHomeModService extends AppServiceProvider
{
    public function register(): void
    {
        $this->app->register(\App\Providers\RegisterService\Home\SecurityManager\RegisterHomeManagerService::class);
        $this->app->register(\App\Providers\RegisterService\Home\Security\RegisterHomeSecurityService::class);
        $this->app->register(\App\Providers\RegisterService\Home\Housekeeping\RegisterHomeHousekeepingService::class);
    }
}