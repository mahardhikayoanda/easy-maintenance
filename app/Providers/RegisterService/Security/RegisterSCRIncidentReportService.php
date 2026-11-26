<?php

namespace App\Providers\RegisterService\Security;

use App\Providers\AppServiceProvider;

class RegisterSCRIncidentReportService extends AppServiceProvider
{
    public function register(): void
    {
        $this->registerService('GetSCRIncidentReportService', \App\Services\Security\Incident\GetSCRIncidentReportService::class);
        $this->registerService('StoreSCRIncidentReportService', \App\Services\Security\Incident\StoreSCRIncidentReportService::class);
        $this->registerService('ApproveSCRIncidentReportService', \App\Services\Security\Incident\ApproveSCRIncidentReportService::class);
        $this->registerService('DeleteSCRIncidentReportService', \App\Services\Security\Incident\DeleteSCRIncidentReportService::class);
    }
}