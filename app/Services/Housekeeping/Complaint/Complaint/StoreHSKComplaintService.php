<?php

namespace App\Services\Housekeeping\Complaint\Complaint;

use App\Helpers\Generate;
use App\Jobs\SendWA;
use App\Models\FileStorage;
use App\Models\Housekeeping\Complaint\HSKComplaint;
use App\Models\Housekeeping\Complaint\HSKComplaintImage;
use App\Models\Housekeeping\MasterData\Area as HSKArea;
use App\Models\Housekeeping\MasterData\AreaLocation as HSKAreaLocation;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreHSKComplaintService extends DefaultService implements ServiceInterface
{

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        $complaint = new HSKComplaint();

        $complaint->manager_id = $dto['manager_id'] ?? null;
        $complaint->area_id = $dto['area_id'];
        $complaint->area_location_id = $dto['area_location_id'];
        $complaint->upkeep_schedule_id = $dto['upkeep_schedule_id'] ?? null;
        $complaint->status = $dto['status'] ?? 1;
        $complaint->complaint_number = $dto['complaint_number'];
        $complaint->applicant_name = $dto['applicant_name'];
        $complaint->applicant_phone_number = $dto['applicant_phone_number'];
        $complaint->problem_detail = $dto['problem_detail'];
        $complaint->special_request = $dto['special_request'];
        $complaint->datetime = $dto['datetime'];
        $complaint->source = $dto['source'] ?? 1;
        $complaint->lat = $dto['lat'] ?? -1;
        $complaint->lng = $dto['lng'] ?? -1;
        $complaint->reject_reason = $dto['reject_reason'] ?? null;
        $complaint->accepted_at = $dto['accepted_at'] ?? null;
        $complaint->rejected_at = $dto['rejected_at'] ?? null;

        $this->prepareAuditActive($complaint);
        $this->prepareAuditInsert($complaint);
        $complaint->save();

        if (isset($dto['complaint_image'])) {
            foreach ($dto['complaint_image'] as $complaint_image) {
                $photo_id = $this->findIdByUuid(FileStorage::query(), $complaint_image);
                $complaint_image =  new HSKComplaintImage();
                $complaint_image->complaint_id = $complaint->id;
                $complaint_image->photo_id = $photo_id;

                $this->prepareAuditActive($complaint_image);
                $this->prepareAuditInsert($complaint_image);
                $complaint_image->save();
            }
        }

        $this->sendNotification($dto);

        $this->results['message'] = "Housekeeping Complaint successfully stored";
        $this->results['data'] = $complaint;
    }

    private function sendNotification ($dto) {
        $area = HSKArea::find($dto['area_id']);
        $list_customer_service = app('ListSiteCustomerService')->execute([
            'site_uuid' => $area->areaLocation->site->uuid
        ])['data'];

        foreach ($list_customer_service as $row) {
            $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
                'user_uuid' => $row->customerService->uuid,
                'site_uuid' => $area->areaLocation->site->uuid
            ])['data'];

            if (isset($row->customerService) and $can_receive_notification) {
                SendWA::dispatch([
                    'phone_number' => $row->customerService->phone_number,
                    'message' => "Komplain Baru, ".$area->name.", ".carbon_parse((int) $dto['datetime'])->addHours(7)->format('d/m/Y H:i:s').". Periksa dan Segera assign manager."
                ]);

            }
        }
    }

    public function prepare($dto)
    {
        if (isset($dto['area_uuid']))
            $dto['area_id'] = $this->findIdByUuid(HSKArea::query(), $dto['area_uuid']);

        if (isset($dto['area_location_uuid']))
            $dto['area_location_id'] = $this->findIdByUuid(HSKAreaLocation::query(), $dto['area_location_uuid']);

        if (isset($dto['manager_uuid']))
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);

        $dto['complaint_number'] = $this->generateComplaintNumber();

        return $dto;
    }

    private function generateComplaintNumber()
    {
        return Generate::generateOrderNumber(HSKComplaint::count() + 1, 5);
    }

    public function rules($dto)
    {
        return [
            'area_location_id' => ['nullable', 'integer', new ExistsId(new HSKAreaLocation)],
            'area_location_uuid' => ['required_without:area_location_id', 'uuid', new ExistsUuid(new HSKAreaLocation)],

            'area_id' => ['nullable', 'integer', new ExistsId(new HSKArea)],
            'area_uuid' => ['required_without:area_id', 'uuid', new ExistsUuid(new HSKArea)],

            'manager_id' => ['nullable', 'integer', new ExistsId(new User())],
            'manager_uuid' => ['nullable', 'uuid', new ExistsUuid(new User())],

            'applicant_name' => ['required'],
            'applicant_phone_number' => ['required'],
            'problem_detail' => ['required'],
            'special_request' => ['nullable']
        ];
    }
}
