<?php

namespace App\Services\ComplaintService;

use App\Helpers\Generate;
use App\Jobs\SendWA;
use App\Models\Area;
use App\Models\Complaint;
use App\Models\ComplaintImage;
use App\Models\FileStorage;
use App\Models\SiteAsset;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreComplaint extends DefaultService implements ServiceInterface
{

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        $complaint = new Complaint();

        $complaint->manager_id = $dto['manager_id'] ?? null;
        $complaint->area_id = $dto['area_id'];
        $complaint->status = $dto['status'];
        $complaint->site_asset_id = $dto['site_asset_id'];
        $complaint->complaint_number = $dto['complaint_number'];
        $complaint->applicant_name = $dto['applicant_name'];
        $complaint->applicant_phone_number = $dto['applicant_phone_number'];
        $complaint->problem_detail = $dto['problem_detail'];
        $complaint->special_request = $dto['special_request'];
        $complaint->datetime = $dto['datetime'];
        $complaint->source = $dto['source'];
        $complaint->lat = $dto['lat'] ?? -1;
        $complaint->lng = $dto['lng'] ?? -1;

        $this->prepareAuditActive($complaint);
        $this->prepareAuditInsert($complaint);
        $complaint->save();

        if (isset($dto['complaint_image'])) {
            foreach ($dto['complaint_image'] as $complaint_image) {
                $photo_id = $this->findIdByUuid(FileStorage::query(), $complaint_image);
                $complaint_image =  new ComplaintImage;
                $complaint_image->complaint_id = $complaint->id;
                $complaint_image->photo_id = $photo_id;

                $this->prepareAuditActive($complaint_image);
                $this->prepareAuditInsert($complaint_image);
                $complaint_image->save();
            }
        }

        $this->sendNotification($dto);

        $this->results['message'] = "Complaint successfully stored";
        $this->results['data'] = $complaint;
    }

    private function sendNotification ($dto) {
        $area = Area::find($dto['area_id']);
        $list_customer_service = app('ListSiteCustomerService')->execute([
            'site_uuid' => $area->site->uuid
        ])['data'];

        foreach ($list_customer_service as $row) {
            $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
                'user_uuid' => $row->customerService->uuid,
                'site_uuid' => $area->site->uuid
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
        $dto['area_id'] = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        $dto['complaint_number'] = $this->generateComplaintNumber();

        if (isset($dto['manager_uuid']))
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);

        return $dto;
    }

    private function generateComplaintNumber()
    {
        return Generate::generateOrderNumber(Complaint::count() + 1, 5);
    }

    public function rules($dto)
    {
        return [
            'manager_uuid' => ['nullable', 'uuid', new ExistsUuid('users')],
            'area_uuid' => ['required', 'uuid', new ExistsUuid('areas')],
            'site_asset_uuid' => ['required', 'uuid', new ExistsUuid('site_assets')],
            'applicant_name' => ['required'],
            'applicant_phone_number' => ['required'],
            'problem_detail' => ['required'],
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
