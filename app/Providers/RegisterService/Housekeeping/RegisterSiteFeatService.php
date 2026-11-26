<?php

namespace App\Providers\RegisterService\Housekeeping;

use App\Providers\AppServiceProvider;

class RegisterSiteFeatService extends AppServiceProvider
{
    public function register(): void
    {
        /** Site Housekeeping */
        $this->registerService('UpdateSiteHousekeepingService', \App\Services\Housekeeping\Site\SiteHousekeeping\UpdateSiteHousekeepingService::class);
        $this->registerService('ToggleSiteHousekeepingNotificationService', \App\Services\Housekeeping\Site\SiteHousekeeping\ToggleSiteHousekeepingNotificationService::class);
        $this->registerService('GetSiteHousekeepingService', \App\Services\Housekeeping\Site\SiteHousekeeping\GetSiteHousekeepingService::class);
        $this->registerService('RemoveHSKHousekeepingFromSiteService', \App\Services\Housekeeping\Site\SiteHousekeeping\RemoveHSKHousekeepingFromSiteService::class);

        /** Site Manager */
        $this->registerService('UpdateHSKSiteManagerService', \App\Services\Housekeeping\Site\SiteManager\UpdateHSKSiteManagerService::class);
        $this->registerService('ToggleHSKSiteManagerNotificationService', \App\Services\Housekeeping\Site\SiteManager\ToggleHSKSiteManagerNotificationService::class);
        $this->registerService('GetHSKSiteManagerService', \App\Services\Housekeeping\Site\SiteManager\GetHSKSiteManagerService::class);
        $this->registerService('RemoveHSKManagerFromSiteService', \App\Services\Housekeeping\Site\SiteManager\RemoveHSKManagerFromSiteService::class);
    }
}