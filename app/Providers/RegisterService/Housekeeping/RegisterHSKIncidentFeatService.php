<?php

namespace App\Providers\RegisterService\Housekeeping;

use App\Providers\AppServiceProvider;

class RegisterHSKIncidentFeatService extends AppServiceProvider
{
    public function register(): void
    {
        $this->registerService('GetHSKIncidentReportService', \App\Services\Housekeeping\Incident\GetHSKIncidentReportService::class);
        $this->registerService('DeleteHSKIncidentReportService', \App\Services\Housekeeping\Incident\DeleteHSKIncidentReportService::class);
        $this->registerService('StoreHSKIncidentReportService', \App\Services\Housekeeping\Incident\StoreHSKIncidentReportService::class);
        $this->registerService('UpdateHSKIncidentReportService', \App\Services\Housekeeping\Incident\UpdateHSKIncidentReportService::class);
        $this->registerService('ApproveHSKIncidentReportService', \App\Services\Housekeeping\Incident\ApproveHSKIncidentReportService::class);
    }
}