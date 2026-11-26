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

class CreateComplaintMaintenanceSchedule extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $site_asset = SiteAsset::find($dto['site_asset_id']);

        $maintenance_schedule = app('StoreMaintenanceSchedule')->execute([
            'manager_uuid' => $dto['manager_uuid'],
            'technicians' => $dto['technicians'],
            'datetime' => $dto['datetime'],
            'site_uuid' => $site_asset->site->uuid,
            'maintenance_type_id' => 2,
            'site_assets' => [
                $site_asset->uuid
            ],
            'send_notif' => true
        ], true);

        $maintenance_asset_complaint_information = new MaintenanceAssetComplaintInformation;

        $maintenance_asset_complaint_information->maintenance_asset_id = $maintenance_schedule['data']->maintenanceAsset[0]->id;
        $maintenance_asset_complaint_information->problem_note = $dto['problem_note'];
        $maintenance_asset_complaint_information->other_information = $dto['other_information'] ?? null;

        $this->prepareAuditActive($maintenance_asset_complaint_information);
        $this->prepareAuditInsert($maintenance_asset_complaint_information);
        $maintenance_asset_complaint_information->save();

        foreach ($dto['maintenance_schedule_complaint_images'] as $index => $row) {

            if (isset($row)) {
                FileStorage::find($row)->update(['is_used'=>true]);
            }

            $maintenance_asset_complaint_image = new MaintenanceAssetComplaintImage;

            $maintenance_asset_complaint_image->maintenance_asset_complaint_information_id = $maintenance_asset_complaint_information->id;
            $maintenance_asset_complaint_image->photo_id = $row;

            $this->prepareAuditActive($maintenance_asset_complaint_image);
            $this->prepareAuditInsert($maintenance_asset_complaint_image);
            $maintenance_asset_complaint_image->save();

        }

        $this->results['data'] = $maintenance_asset_complaint_information;
        $this->results['message'] = "Complaint successfully created";
    }

    public function prepare ($dto) {
        $dto['maintenance_schedule_complaint_images'] = [];
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);

        if (isset($dto['photo'])) {
            $photos = explode(',',$dto['photo']);

            if (empty($photos) or $photos == null)
            throw new CustomException('Image required');

            foreach ($photos as $index => $row) {
                $photo_id = $this->findIdByUuid(FileStorage::query(), $row);
                if (FileStorage::find( $photo_id ) == null) {
                    throw new CustomException("Photo uuid ".($index+1)." not exists",500);
                }
                $dto['maintenance_schedule_complaint_images'][$index] = $photo_id;
            }
        }
        // note: tambahan
        // if (strpos($dto['technicians'], ',') === false){
        //     $dto['technicians'] = explode(",",$dto['technicians']);
        // }

        if (is_string($dto['technicians'])) {
            $dto['technicians'] = explode(',', $dto['technicians']);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_asset_uuid' => ['required', 'uuid', new ExistsUuid('site_assets')],
            'manager_uuid' => ['required', 'uuid', new ExistsUuid('users')],
            'problem_note' => ['required'],
            'other_information' => ['nullable'],
            'photo' => ['nullable'],
        ];
    }

    public function messages ($dtos) {
        return [];
    }

}