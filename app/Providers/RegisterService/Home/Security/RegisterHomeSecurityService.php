<?php

namespace App\Providers\RegisterService\Home\Security;

use App\Providers\AppServiceProvider;
use App\Services\Home\Security\GetHomeSecurityService;

class RegisterHomeSecurityService extends AppServiceProvider
{
    public function register(): void
    {
        $this->registerService('GetHomeSecurityService', GetHomeSecurityService::class);
    }
}