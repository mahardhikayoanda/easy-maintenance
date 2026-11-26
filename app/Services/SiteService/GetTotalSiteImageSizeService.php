<?php
namespace App\Services\SiteService;

use App\Services\FileStorageService\TotalImagesSizeFunctions;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetTotalSiteImageSizeService extends DefaultService implements ServiceInterface {

    public function process ($dto) 
    {
        $queries = new TotalImagesSizeFunctions;

        // MAINTENANCE / SECURITY / HOUSEKEEPING
        $maintenanceReportImageTotalSize = $queries->maintenanceReportImageTotalSize();
        $maintenanceComplaintImageTotalSize = $queries->maintenanceComplaintImageTotalSize();
        $patrolReportImageTotalSize = $queries->patrolReportImageTotalSize();
        $patrolComplaintImageTotalSize = $queries->patrolComplaintImageTotalSize();
        $upkeepReportImageTotalSize = $queries->upkeepReportImageTotalSize();
        $upkeepComplaintImageTotalSize = $queries->upkeepComplaintImageTotalSize();

        // COMPLAINT
        $engineeringComplaintImageTotalSize = $queries->engineeringComplaintImageTotalSize();
        $securityComplaintImageTotalSize = $queries->securityComplaintImageTotalSize();
        $housekeepingComplaintImageTotalSize = $queries->housekeepingComplaintImageTotalSize();

        // INCIDENT
        $engineeringIncidentImageTotalSize = $queries->engineeringIncidentImageTotalSize();
        $securityIncidentImageTotalSize = $queries->securityIncidentImageTotalSize();
        $housekeepingIncidentImageTotalSize = $queries->housekeepingIncidentImageTotalSize();

        // GENERAL
        $siteImageSize = $queries->siteImageSize();
        $siteAssetImageSize = $queries->siteAssetImageSize();

        // VISITOR
        $visitorImageSize = $queries->visitorImageSize();

        $data = [
            'mt_rp' => $maintenanceReportImageTotalSize,
            'mt_cp' => $maintenanceComplaintImageTotalSize,
            'ptr_rp' => $patrolReportImageTotalSize,
            'ptr_cp' => $patrolComplaintImageTotalSize,
            'upk_rp' => $upkeepReportImageTotalSize,
            'upk_rp' => $upkeepComplaintImageTotalSize,

            'eng_cp' => $engineeringComplaintImageTotalSize,
            'scr_cp' => $securityComplaintImageTotalSize,
            'hsk_cp' => $housekeepingComplaintImageTotalSize,

            'eng_inc' => $engineeringIncidentImageTotalSize,
            'scr_inc' => $securityIncidentImageTotalSize,
            'hsk_inc' => $housekeepingIncidentImageTotalSize,

            'site' => $siteImageSize,
            'site_asset' => $siteAssetImageSize,

            'visitor' => $visitorImageSize,
        ];

        $this->results['data'] = $data;
        $this->results['message'] = "total size successfully fetched";
    }

}
