<?php

namespace App\Providers\RegisterService\Security;

use App\Providers\AppServiceProvider;

class RegisterSCRComplaintFeatService extends AppServiceProvider
{
    public function register(): void
    {
        /** Complaint */
        $this->registerService('GetSCRComplaintService', \App\Services\Security\Complaint\Complaint\GetSCRComplaintService::class);
        $this->registerService('StoreSCRComplaintService', \App\Services\Security\Complaint\Complaint\StoreSCRComplaintService::class);
        $this->registerService('UpdateSCRComplaintService', \App\Services\Security\Complaint\Complaint\UpdateSCRComplaintService::class);
        $this->registerService('DeleteSCRComplaintService', \App\Services\Security\Complaint\Complaint\DeleteSCRComplaintService::class);
    }
}