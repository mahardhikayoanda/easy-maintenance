<?php
namespace App\Services\MaintenanceScheduleService;

use App\Exceptions\CustomException;
use App\Models\SiteAsset;
use App\Rules\ExistsUuid;
use App\Models\FileStorage;
use App\Models\MaintenanceAssetComplaintImage;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\MaintenanceAssetComplaintInformation;
use App\Models\User;
use App\Rules\ExistsData;

class CreateMaintenanceSchedule extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $maintenance_schedule = app('StoreMaintenanceSchedule')->execute([
            'site_uuid' => $dto['site_asset']->site->uuid,
            'maintenance_title_uuid' => $dto['maintenance_title_uuid'],
            'maintenance_type_id' => 1,
            'site_assets' => [$dto['site_asset']->uuid],
            'technicians' => $dto['technicians'],
            'datetime' => (int) $dto['datetime'],
            'manager_id' => $dto['manager_id']
        ],true)['data'];

        $this->results['data'] = $maintenance_schedule;
        $this->results['message'] = "Complaint successfully created";
    }

    public function prepare ($dto) {
        if (isset($dto['site_asset_uuid'])) {
            $input_site_asset_dto = ['site_asset_uuid'=> $dto['site_asset_uuid']];
        } else {
            $input_site_asset_dto = ['qr_string'=> $dto['qr_string']];
        }
        $dto['site_asset'] = app('GetSiteAsset')->execute($input_site_asset_dto)['data'];
        $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);


        return $dto;
    }

    public function rules ($dto) {
        return [
            'manager_uuid' => ['required','uuid', new ExistsUuid('users')],
            'maintenance_title_uuid' => ['required','uuid', new ExistsUuid('maintenance_titles')],
            'site_asset_uuid' => ['required_if:qr_string,==,null', 'uuid', new ExistsUuid('site_assets')],
            'qr_string' => ['required_if:site_asset_uuid,==,null', new ExistsData('site_assets','qr_string')],
            'datetime' => ['required','numeric'],
            'technicians' => ['required','array'],
            'technicians.*' => ['required','uuid', new ExistsUuid('users')],
        ];
    }

    public function messages ($dtos) {
        return [];
    }

}
