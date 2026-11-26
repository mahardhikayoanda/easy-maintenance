<?php

namespace App\Services\Home\SecurityManager;

use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetHomeManagerService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);
        $user = auth()->user();
        $visibleDepartments = [];

        if ($user->managerIsInChargeOfSite->pluck('site_id')->count() and $user->managerIsInChargeOfSite->pluck('site_id')->contains($dto['site']['id'])) {
            $assets = app('GetSiteAsset')->execute(['site_uuid' => $dto['site']['uuid']])['data'];
            $technicians = app('ListSiteTechnician')->execute(['site_id_in' => [$dto['site']['id']]])['data'];
            $maintenances = app('GetMaintenanceSchedule')->execute(['site_uuid' => [$dto['site']['uuid']]])['data'];

            $visibleDepartments[] = [
                'department_name' => "Engineering",
                'department_code' => "engineering",
                'stats' => [
                    ["label" => "Asset", "value" => count($assets)],
                    ["label" => "Teknisi", "value" => count($technicians)],
                    ["label" => "Pengerjaan", "value" => count($maintenances)]
                ]
            ];
        }

        if ($user->siteManagerSecurities->pluck('site_id')->count() and $user->siteManagerSecurities->pluck('site_id')->contains($dto['site']['id'])) {
            $area = app('GetSCRAreaService')->execute(['site_uuid' => $dto['site']['uuid']])['data'];
            $securities = app('GetSiteSecurityService')->execute(['site_id_in' => [$dto['site']['id']]])['data'];
            $patrols = app('GetPatrolScheduleService')->execute(['site_uuid' => [$dto['site']['uuid']]])['data'];

            $visibleDepartments[] = [
                'department_name' => "Security",
                'department_code' => "security",
                'stats' => [
                    ["label" => "Area", "value" => count($area)],
                    ["label" => "Petugas", "value" => count($securities)],
                    ["label" => "Pekerjaan", "value" => count($patrols)]
                ]
            ];
        }

        if ($user->siteManagerHousekeepings->pluck('site_id')->count() and $user->siteManagerHousekeepings->pluck('site_id')->contains($dto['site']['id'])) {
            $housekeeping_area = app('GetHSKAreaService')->execute(['site_uuid' => $dto['site']['uuid']])['data'];
            $housekeepings = app('GetSiteHousekeepingService')->execute(['site_id_in' => [$dto['site']['id']]])['data'];
            $upkeeps = app('GetUpkeepScheduleService')->execute(['site_uuid' => [$dto['site']['uuid']]])['data'];
            
            $visibleDepartments[] = [
                'department_name' => "Housekeeping",
                'department_code' => "housekeeping",
                'stats' => [
                    ["label" => "Area", "value" => count($housekeeping_area)],
                    ["label" => "Petugas", "value" => count($housekeepings)],
                    ["label" => "Pekerjaan", "value" => count($upkeeps)]
                ]
            ];
        }
        
        $this->results['data'] = $visibleDepartments;
    }

    public function prepare($dto)
    {
        $dto['site'] = app('GetSite')->execute([
            'site_uuid' => $dto['site_uuid']
        ])['data'];

        return $dto;
    }
}