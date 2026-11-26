<?php
namespace App\Services\Housekeeping\Complaint\Complaint;

use App\Models\FileStorage;
use App\Models\Housekeeping\Complaint\HSKComplaint;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteHSKComplaintService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $complaint = HSKComplaint::find($dto['complaint_id']);

        foreach ($complaint->complaintImage as $complaint_image) {
            FileStorage::find($complaint_image->photo_id)->update(['is_used'=>false]);
            $complaint_image->active = 0;
            $complaint_image->deleted_at = now()->format('U');
            $complaint_image->save();
        }

        $this->results['message'] = "Housekeeping Complaint successfully deleted";
        $this->results['data'] =  $this->activeAndRemoveData($complaint, $dto);
    }

    public function prepare ($dto) {
        $dto['complaint_id'] = $this->findIdByUuid(HSKComplaint::query(), $dto['complaint_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'complaint_uuid' => ['required', 'uuid', new ExistsUuid('hsk_cmp_complaints')]
        ];
    }

}
