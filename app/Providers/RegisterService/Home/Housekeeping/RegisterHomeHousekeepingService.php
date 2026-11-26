<?php

namespace App\Providers\RegisterService\Home\Housekeeping;

use App\Providers\AppServiceProvider;
use App\Services\Home\Housekeeping\GetHomeHousekeepingService;

class RegisterHomeHousekeepingService extends AppServiceProvider
{
    public function register(): void
    {
        $this->registerService('GetHomeHousekeepingService', GetHomeHousekeepingService::class);
    }
}