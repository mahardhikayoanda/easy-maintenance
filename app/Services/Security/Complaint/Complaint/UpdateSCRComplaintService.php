<?php
namespace App\Services\Security\Complaint\Complaint;

use App\Jobs\SendWA;
use App\Models\FileStorage;
use App\Models\Security\Complaint\SCRComplaint;
use App\Models\Security\Complaint\SCRComplaintImage;
use App\Models\Security\MasterData\Area as SCRArea;
use App\Models\Security\MasterData\AreaLocation as SCRAreaLocation;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateSCRComplaintService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $complaint = SCRComplaint::find($dto['complaint_id']);

        $complaint->manager_id = $dto['manager_id'] ?? $complaint->manager_id;
        $complaint->area_id = $dto['area_id'] ?? $complaint->area_id;
        $complaint->area_location_id = $dto['area_location_id'] ?? $complaint->area_location_id;
        $complaint->patrol_schedule_id = $dto['patrol_schedule_id'] ?? $complaint->patrol_schedule_id;

        $complaint->status = $dto['status'] ?? $complaint->status;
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
            $images = SCRComplaintImage::where('complaint_id', $complaint->id)->get();
            if (count($images) > 0){
                foreach ($images as $item){
                    $this->prepareAuditRemove($item);
                    $this->prepareAuditNonActive($item);
                    $item->save();
                }
            }

            foreach ($dto['complaint_image'] as $complaint_image) {
                $photo_id = $this->findIdByUuid(FileStorage::query(), $complaint_image);
                $complaint_image =  new SCRComplaintImage();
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
        $area = SCRArea::find($dto['area_id']);
        $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
            'user_uuid' => $manager->uuid,
            'site_uuid' => $area->areaLocation->site->uuid
        ])['data'];

        if (isset($manager) and $can_receive_notification) {
            SendWA::dispatch([
                'phone_number' => $manager->phone_number,
                'message' => "Komplain Baru, ".$area->name.", ".carbon_parse((int) $dto['datetime'])->addHours(7)->format('d/m/Y H:i:s').". Periksa dan Segera kirim petugas."
            ]);

        }
    }

    public function prepare ($dto) {
        if (isset($dto['complaint_uuid']))
            $dto['complaint_id'] = $this->findIdByUuid(SCRComplaint::query(), $dto['complaint_uuid']);

        if (isset($dto['area_uuid']))
            $dto['area_id'] = $this->findIdByUuid(SCRArea::query(), $dto['area_uuid']);

        if (isset($dto['area_location_uuid']))
            $dto['area_location_id'] = $this->findIdByUuid(SCRAreaLocation::query(), $dto['area_location_uuid']);

        if (isset($dto['manager_uuid']))
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);

        if (isset($dto['patrol_schedule_uuid']))
            $dto['patrol_schedule_id'] = $this->findIdByUuid(PatrolSchedule::query(), $dto['patrol_schedule_uuid']);

        return $dto;
    }


    public function rules ($dto) {
        return [
            'complaint_id' => ['nullable', 'integer', new ExistsId(new SCRComplaint)],
            'complaint_uuid' => ['required_without:complaint_id', 'uuid', new ExistsUuid(new SCRComplaint)],

            'area_location_id' => ['nullable', 'integer', new ExistsId(new SCRAreaLocation)],
            'area_location_uuid' => ['nullable', 'uuid', new ExistsUuid(new SCRAreaLocation)],

            'area_id' => ['nullable', 'integer', new ExistsId(new SCRArea)],
            'area_uuid' => ['nullable', 'uuid', new ExistsUuid(new SCRArea)],

            'manager_id' => ['nullable', 'integer', new ExistsId(new User())],
            'manager_uuid' => ['nullable', 'uuid', new ExistsUuid(new User())],

            'applicant_name' => ['nullable'],
            'applicant_phone_number' => ['nullable'],
            'problem_detail' => ['nullable'],
            'special_request' => ['nullable']
        ];
    }

}
