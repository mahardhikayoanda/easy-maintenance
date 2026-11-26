<?php

namespace App\Providers\RegisterService\Security;

use App\Providers\AppServiceProvider;

class RegisterSiteFeatService extends AppServiceProvider
{
    public function register(): void
    {
        /** Site Security */
         $this->registerService('AddSCRSiteSecurityService', \App\Services\Security\Site\SiteSecurity\AddSCRSiteSecurityService::class);
        $this->registerService('RemoveSCRSecurityFromSiteService', \App\Services\Security\Site\SiteSecurity\RemoveSCRSecurityFromSiteService::class);
        $this->registerService('UpdateSiteSecurityService', \App\Services\Security\Site\SiteSecurity\UpdateSiteSecurityService::class);
        $this->registerService('ToggleSiteSecurityNotificationService', \App\Services\Security\Site\SiteSecurity\ToggleSiteSecurityNotificationService::class);
        $this->registerService('GetSiteSecurityService', \App\Services\Security\Site\SiteSecurity\GetSiteSecurityService::class);

        /** Site Manager */
        $this->registerService('AddSCRSiteManagerService', \App\Services\Security\Site\SiteManager\AddSCRSiteManagerService::class);
        $this->registerService('RemoveSCRManagerFromSiteService', \App\Services\Security\Site\SiteManager\RemoveSCRManagerFromSiteService::class);
        $this->registerService('UpdateSCRSiteManagerService', \App\Services\Security\Site\SiteManager\UpdateSCRSiteManagerService::class);
        $this->registerService('ToggleSCRSiteManagerNotificationService', \App\Services\Security\Site\SiteManager\ToggleSCRSiteManagerNotificationService::class);
        $this->registerService('GetSCRSiteManagerService', \App\Services\Security\Site\SiteManager\GetSCRSiteManagerService::class);
    }
}