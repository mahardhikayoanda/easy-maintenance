<?php
namespace App\Services\ComplaintService;

use App\Helpers\Generate;
use App\Jobs\SendWA;
use App\Models\Area;
use App\Models\Complaint;
use App\Models\ComplaintImage;
use App\Models\FileStorage;
use App\Models\MaintenanceSchedule;
use App\Models\SiteAsset;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateComplaint extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $complaint = Complaint::find($dto['complaint_id']);

        $complaint->manager_id = $dto['manager_id'] ?? $complaint->manager_id;
        $complaint->area_id = $dto['area_id'] ?? $complaint->area_id;
        $complaint->maintenance_schedule_id = $dto['maintenance_schedule_id'] ?? $complaint->maintenance_schedule_id;
        $complaint->status = $dto['status'] ?? $complaint->status;
        $complaint->site_asset_id = $dto['site_asset_id'] ?? $complaint->site_asset_id;
        $complaint->complaint_number = $dto['complaint_number'] ?? $complaint->complaint_number;
        $complaint->applicant_name = $dto['applicant_name'] ?? $complaint->applicant_name;
        $complaint->applicant_phone_number = $dto['applicant_phone_number'] ?? $complaint->applicant_phone_number;
        $complaint->problem_detail = $dto['problem_detail'] ?? $complaint->problem_detail;
        $complaint->special_request = $dto['special_request'] ?? $complaint->special_request;
        $complaint->datetime = $dto['datetime'] ?? $complaint->datetime;
        $complaint->source = $dto['source'] ?? $complaint->source;
        $complaint->lat = $dto['lat'] ?? $complaint->lat;
        $complaint->lng = $dto['lng'] ?? $complaint->lng;
        $complaint->reject_reason = $dto['reject_reason'] ?? $complaint->reject_reason;
        $complaint->accepted_at = $dto['accepted_at'] ?? $complaint->accepted_at;
        $complaint->rejected_at = $dto['rejected_at'] ?? $complaint->rejected_at;

        $this->prepareAuditUpdate($complaint);
        $complaint->save();

        if (isset($dto['complaint_image'])) {
            ComplaintImage::where('complaint_id', $complaint->id)->delete();
            foreach ($dto['complaint_image'] as $complaint_image) {
                $photo_id = $this->findIdByUuid(FileStorage::query(), $complaint_image);
                $complaint_image =  new ComplaintImage();
                $complaint_image->complaint_id = $complaint->id;
                $complaint_image->photo_id = $photo_id;

                $this->prepareAuditActive($complaint_image);
                $this->prepareAuditInsert($complaint_image);
                $complaint_image->save();
            }
        }

        if ($complaint->status == 2 and $complaint->manager_id != null) {
            $dto['area_id'] = $complaint->area_id;
            $dto['datetime'] = $complaint->datetime;
            $this->sendNotification($dto);
        }

        $this->results['message'] = "Complaint successfully updated";
        $this->results['data'] = $complaint;
    }

    private function sendNotification ($dto) {
        $manager = User::find($dto['manager_id']);
        $area = Area::find($dto['area_id']);
        $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
            'user_uuid' => $manager->uuid,
            'site_uuid' => $area->site->uuid
        ])['data'];

        if (isset($manager) and $can_receive_notification) {
            SendWA::dispatch([
                'phone_number' => $manager->phone_number,
                'message' => "Komplain Baru, ".$area->name.", ".carbon_parse((int) $dto['datetime'])->addHours(7)->format('d/m/Y H:i:s').". Periksa dan Segera kirim petugas."
            ]);

        }
    }

    public function prepare ($dto) {
        $dto['complaint_id'] = $this->findIdByUuid(Complaint::query(), $dto['complaint_uuid']);

        if (isset($dto['manager_uuid']))
        $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);

        if (isset($dto['area_uuid']))
        $dto['area_id'] = $this->findIdByUuid(Area::query(), $dto['area_uuid']);

        if (isset($dto['site_asset_uuid']))
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);


        if (isset($dto['maintenance_schedule_uuid']))
        $dto['maintenance_schedule_id'] = $this->findIdByUuid(MaintenanceSchedule::query(), $dto['maintenance_schedule_uuid']);
        return $dto;
    }


    public function rules ($dto) {
        return [
            'complaint_uuid' => ['required','uuid', new ExistsUuid('complaints')],
            'manager_uuid' => ['nullable', 'uuid', new ExistsUuid('users')],
            'area_uuid' => ['nullable', 'uuid', new ExistsUuid('areas')],
            'site_asset_uuid' => ['nullable', 'uuid', new ExistsUuid('site_assets')],
            'applicant_name' => ['nullable'],
            'applicat_phone_number' => ['nullable'],
            'problem_detail' => ['nullable'],
            'special_request' => ['nullable']
        ];
    }


    public function messages($dto)
    {
        return [
            'manager_uuid.required' => 'Manager field is required',
            'area_uuid.required' => 'Area field is required',
            'site_asset_uuid.required' => 'Asset field is required',
        ];
    }

}
