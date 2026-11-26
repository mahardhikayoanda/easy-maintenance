<?php
namespace App\Services\MaintenanceScheduleService\MultipleAsset;

use App\Exceptions\CustomException;
use App\Rules\ExistsUuid;
use App\Models\FileStorage;
use App\Models\MaintenanceAsset;
use App\Models\MaintenanceAssetComplaintImage;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\MaintenanceAssetComplaintInformation;
use App\Models\MaintenanceSchedule;
use App\Models\TechnicianOnAssetMaintenance;

class EditMultipleAssetComplaintMaintenanceSchedule extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $maintenance_schedule = MaintenanceSchedule::find($dto['maintenance_schedule_id']);
        $maintenance_schedule->datetime = $dto['datetime'] ?? $maintenance_schedule->datetime;
        $this->prepareAuditUpdate($maintenance_schedule);
        $maintenance_schedule->save();

        foreach ($dto['site_assets'] as $site_asset){
            $maintenance_asset = MaintenanceAsset::where('uuid', $site_asset['maintenance_asset_uuid'])->first();

            $maintenance_asset_complaint_information = MaintenanceAssetComplaintInformation::find($maintenance_asset->maintenanceAssetComplaintInformation->id);
            $maintenance_asset_complaint_information->problem_note = $site_asset['problem_note'] ?? $maintenance_asset_complaint_information->problem_note;
            $maintenance_asset_complaint_information->other_information = $site_asset['other_information'] ?? $maintenance_asset_complaint_information->other_information;
            $this->prepareAuditUpdate($maintenance_asset_complaint_information);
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

            // cek jika ada uuid foto lama yang perlu dihapus
            $old_photo_ids = $maintenance_asset_complaint_information->maintenanceAssetComplaintImage
            ->where('deleted_at', null)
            ->pluck('photo_id')
            ->toArray();

            $deleted_photo_ids = array_diff($old_photo_ids, $dto['maintenance_schedule_complaint_images']);
            if (count($deleted_photo_ids) > 0){
                foreach ($deleted_photo_ids as $id){
                    FileStorage::find($id)->update(['is_used' => false]);
                    MaintenanceAssetComplaintImage::where('photo_id', $id)
                    ->where('maintenance_asset_complaint_information_id',$maintenance_asset->maintenanceAssetComplaintInformation->id)
                    ->delete();
                }
            }

            foreach ($dto['maintenance_schedule_complaint_images'] as $index => $row) {

                $check_image = MaintenanceAssetComplaintImage::where('photo_id', $row)
                ->where('maintenance_asset_complaint_information_id',$maintenance_asset->maintenanceAssetComplaintInformation->id)
                ->where('deleted_at', null)
                ->first();

                if (!isset($check_image)){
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

            $assigned_tcn = explode(',',$site_asset['technicians']);
            TechnicianOnAssetMaintenance::where('maintenance_asset_id',$maintenance_asset->id)->delete();
            foreach ($assigned_tcn as $tcn){
                app('AddTechnicianOnMaintenanceAsset')->execute([
                    'technician_uuid' => $tcn,
                    'maintenance_asset_uuid' => $maintenance_asset->uuid
                ]);
            }
        }


        $this->results['data'] = $maintenance_schedule['data'];
        $this->results['message'] = "Complaint successfully created";
    }

    public function prepare ($dto) {
        $dto['maintenance_schedule_id'] = $this->findIdByUuid(MaintenanceSchedule::query(), $dto['maintenance_schedule_uuid']);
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