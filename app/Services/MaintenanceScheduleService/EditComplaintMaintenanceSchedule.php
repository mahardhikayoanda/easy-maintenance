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

class EditComplaintMaintenanceSchedule extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $maintenance_schedule = app('UpdateMaintenanceSchedule')->execute([
            'maintenance_schedule_uuid' => $dto['maintenance_schedule_uuid'],
            'technician_uuid' => $dto['technician_uuid'],
            'datetime' => $dto['datetime'],
            ],true
        )['data'];

        $maintenance_asset_complaint_information = $maintenance_schedule->maintenanceAsset[0]->maintenanceAssetComplaintInformation;

        $maintenance_asset_complaint_information->problem_note = $dto['problem_note'] ?? $maintenance_asset_complaint_information->problem_note;
        $maintenance_asset_complaint_information->other_information = $dto['other_information'] ?? $maintenance_asset_complaint_information->other_information;

        $this->prepareAuditUpdate($maintenance_asset_complaint_information);
        $maintenance_asset_complaint_information->save();

        MaintenanceAssetComplaintImage::where('maintenance_asset_complaint_information_id', $maintenance_asset_complaint_information->id)->delete();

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
        $photos = explode(',',$dto['photo']);

        if (empty($photos) or $photos == null)
        throw new CustomException('Image required', 400);

        foreach ($photos as $index => $row) {
            $photo_id = $this->findIdByUuid(FileStorage::query(), $row);
            if (FileStorage::find( $photo_id ) == null) {
                throw new CustomException("Photo uuid ".($index+1)." not exists",500);
            }
            $dto['maintenance_schedule_complaint_images'][$index] = $photo_id;
        }
        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_schedule_uuid' => ['uuid', 'required', new ExistsUuid('maintenance_schedules')],
            'problem_note' => ['required'],
            'other_information' => ['nullable'],
            'photo' => ['required'],
        ];
    }

    public function messages ($dtos) {
        return [];
    }

}
