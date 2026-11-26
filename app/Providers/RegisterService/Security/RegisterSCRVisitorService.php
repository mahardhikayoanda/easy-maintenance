<?php

namespace App\Providers\RegisterService\Security;

use App\Providers\AppServiceProvider;

class RegisterSCRVisitorService extends AppServiceProvider
{
    public function register(): void
    {
        $this->registerService('GetSCRVisitorService', \App\Services\Security\GuestBook\Visitor\GetSCRVisitorService::class);
        $this->registerService('StoreSCRVisitorService', \App\Services\Security\GuestBook\Visitor\StoreSCRVisitorService::class);
        $this->registerService('UpdateSCRVisitorService', \App\Services\Security\GuestBook\Visitor\UpdateSCRVisitorService::class);
    }
}