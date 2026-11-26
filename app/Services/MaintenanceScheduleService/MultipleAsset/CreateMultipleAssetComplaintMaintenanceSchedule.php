<?php
namespace App\Services\MaintenanceScheduleService\MultipleAsset;

use App\Exceptions\CustomException;
use App\Models\SiteAsset;
use App\Rules\ExistsUuid;
use App\Models\FileStorage;
use App\Models\MaintenanceAsset;
use App\Models\MaintenanceAssetComplaintImage;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\MaintenanceAssetComplaintInformation;
use App\Rules\ExistsData;
use Illuminate\Validation\Rule;

class CreateMultipleAssetComplaintMaintenanceSchedule extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $maintenance_schedule = app('StoreMaintenanceSchedule')->execute([
            'manager_uuid' => $dto['manager_uuid'],
            'technicians' => $dto['technicians'],
            'datetime' => (int) $dto['datetime'],
            'site_uuid' => $dto['site_uuid'],
            'maintenance_type_id' => 2,
            'site_assets' => $dto['site_asset_uuids'],
            'send_notif' => true
        ], true);

        foreach ($dto['site_assets'] as $site_asset){
            $maintenance_asset = MaintenanceAsset::where('maintenance_schedule_id', $maintenance_schedule['data']->id)
                ->where('site_asset_id', $this->findIdByUuid(SiteAsset::query(), $site_asset['uuid']))
                ->first();

            $assigned_tcn = explode(',',$site_asset['technicians']);
            foreach ($assigned_tcn as $tcn){
                app('AddTechnicianOnMaintenanceAsset')->execute([
                    'technician_uuid' => $tcn,
                    'maintenance_asset_uuid' => $maintenance_asset->uuid
                ], true);
            }

            $maintenance_asset_complaint_information = new MaintenanceAssetComplaintInformation;

            $maintenance_asset_complaint_information->maintenance_asset_id = $maintenance_asset->id;
            $maintenance_asset_complaint_information->problem_note = $site_asset['problem_note'];
            $maintenance_asset_complaint_information->other_information = $site_asset['other_information'] ?? null;

            $this->prepareAuditActive($maintenance_asset_complaint_information);
            $this->prepareAuditInsert($maintenance_asset_complaint_information);
            $maintenance_asset_complaint_information->save();

            $dto['maintenance_schedule_complaint_images'] = [];

            if (isset($site_asset['photo'])) {
                $photos = explode(',',$site_asset['photo']);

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
        }


        $this->results['data'] = $maintenance_schedule['data'];
        $this->results['message'] = "Complaint successfully created";
    }

    public function prepare ($dto) {
        $obj = collect($dto['site_assets']);

        if (isset($dto['qr_string']) and $dto['qr_string'] != '') {
            $dto['site_asset_uuids'] = [$dto['qr_string']];
        } else {
            $site_assets = $obj->pluck('uuid')->toArray();
            $dto['site_asset_uuids'] = $site_assets;
        }

        // array teknisi dan site asset untuk input service StoreMaintenanceSchedule
        $technicians = $obj->pluck('technicians')->toArray();
        $dto['technicians'] = array_unique(explode(',',implode(',',$technicians)));

        return $dto;
    }

    public function rules ($dto) {
        return [
            'manager_uuid' => ['required', 'uuid', new ExistsUuid('users')],
        ];
    }

    public function messages ($dtos) {
        return [];
    }

}