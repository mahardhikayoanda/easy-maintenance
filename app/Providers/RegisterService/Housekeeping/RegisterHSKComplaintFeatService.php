<?php

namespace App\Providers\RegisterService\Housekeeping;

use App\Providers\AppServiceProvider;

class RegisterHSKComplaintFeatService extends AppServiceProvider
{
    public function register(): void
    {
        /** Complaint */
        $this->registerService('GetHSKComplaintService', \App\Services\Housekeeping\Complaint\Complaint\GetHSKComplaintService::class);
        $this->registerService('StoreHSKComplaintService', \App\Services\Housekeeping\Complaint\Complaint\StoreHSKComplaintService::class);
        $this->registerService('UpdateHSKComplaintService', \App\Services\Housekeeping\Complaint\Complaint\UpdateHSKComplaintService::class);
        $this->registerService('DeleteHSKComplaintService', \App\Services\Housekeeping\Complaint\Complaint\DeleteHSKComplaintService::class);
    }
}