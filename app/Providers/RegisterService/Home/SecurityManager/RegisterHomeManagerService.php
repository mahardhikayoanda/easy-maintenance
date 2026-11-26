<?php

namespace App\Providers\RegisterService\Home\SecurityManager;

use App\Providers\AppServiceProvider;
use App\Services\Home\SecurityManager\GetHomeManagerService;

class RegisterHomeManagerService extends AppServiceProvider
{
    public function register(): void
    {
        $this->registerService('GetHomeManagerService', GetHomeManagerService::class);
    }
}