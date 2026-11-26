<?php
namespace App\Services\SiteService;

use App\Helpers\DateTime;
use App\Models\MaintenanceSchedule;
use App\Models\Site;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetSiteMaintenanceStatusCounter extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $this->results['data'] = [
            "schedule" => [
                "baru" => Self::countMaintenance($dto['site_id'],1,$dto['date_range'],1),
                "berjalan" => Self::countMaintenance($dto['site_id'],1,$dto['date_range'],2),
                "approval" => Self::countMaintenance($dto['site_id'],1,$dto['date_range'],3),
                "tunda" => Self::countMaintenance($dto['site_id'],1,$dto['date_range'],4),
                "selesai" => Self::countMaintenance($dto['site_id'],1,$dto['date_range'],5),
            ],
            "complaint" => [
                "baru" => Self::countMaintenance($dto['site_id'],2,$dto['date_range'],1),
                "berjalan" => Self::countMaintenance($dto['site_id'],2,$dto['date_range'],2),
                "approval" => Self::countMaintenance($dto['site_id'],2,$dto['date_range'],3),
                "tunda" => Self::countMaintenance($dto['site_id'],2,$dto['date_range'],4),
                "selesai" => Self::countMaintenance($dto['site_id'],2,$dto['date_range'],5),
            ],
        ];
        $this->results['message'] = "Site maintenance status counter successfully fetched";
    }

    private function countMaintenance ($site_id, $maintenance_type_id, $date_range, $maintenance_asset_status) {
        return MaintenanceSchedule::where('deleted_at',null)
        ->where('site_id', $site_id)
        ->where('status',$maintenance_asset_status)
        ->where('maintenance_type_id',$maintenance_type_id)
        ->where(function ($q) use ($date_range) {
            $q->where('datetime',">=",$date_range['start_date'])->where('datetime',"<=",$date_range['end_date']);
        })
        ->count();
    }

    public function prepare ($dto) {
        $dto['date_range'] = DateTime::getDateRangeByMonth($dto['month'], $dto['year']);
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            "site_uuid" => ['required', 'uuid', new ExistsUuid('sites')],
            "month" => ['required','numeric'],
            "year" => ['required','numeric']
        ];
    }
}
