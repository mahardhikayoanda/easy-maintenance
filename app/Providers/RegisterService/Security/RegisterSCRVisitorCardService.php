<?php

namespace App\Providers\RegisterService\Security;

use App\Providers\AppServiceProvider;

class RegisterSCRVisitorCardService extends AppServiceProvider
{
    public function register(): void
    {
        $this->registerService('DeleteSCRVisitorCardService', \App\Services\Security\GuestBook\VisitorCard\DeleteSCRVisitorCardService::class);
        $this->registerService('GetSCRVisitorCardService', \App\Services\Security\GuestBook\VisitorCard\GetSCRVisitorCardService::class);
        $this->registerService('StoreSCRVisitorCardService', \App\Services\Security\GuestBook\VisitorCard\StoreSCRVisitorCardService::class);
        $this->registerService('UpdateSCRVisitorCardService', \App\Services\Security\GuestBook\VisitorCard\UpdateSCRVisitorCardService::class);
        $this->registerService('GenerateSCRVisitorCardService', \App\Services\Security\GuestBook\VisitorCard\GenerateSCRVisitorCardService::class);
    }
}