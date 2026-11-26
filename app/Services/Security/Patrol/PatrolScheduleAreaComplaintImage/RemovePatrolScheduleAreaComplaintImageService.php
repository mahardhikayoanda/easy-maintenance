<?php
namespace App\Services\Security\Patrol\PatrolScheduleAreaComplaintImage;

use App\Models\FileStorage;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\Security\Patrol\PatrolScheduleAreaComplaintInformation;
use App\Models\Security\Patrol\PatrolScheduleAreaComplaintImage;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemovePatrolScheduleAreaComplaintImageService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        PatrolScheduleAreaComplaintImage::where('photo_id',$dto['photo_id'])->where('patrol_schedule_area_complaint_information_id', $dto['patrol_schedule_area_complaint_information_id'])->delete();
        FileStorage::find($dto['photo_id'])->update(['is_used' => false]);

        $this->results['data'] = [];
        $this->results['message'] = "Photo successfully removed from Patrol Schedule Area Complaint";
    }


    private function prepare ($dto) {
        if (isset($dto['photo_uuid']))
        $dto['photo_id'] = $this->findIdByUuid(FileStorage::query(), $dto['photo_uuid']);

        if (isset($dto['patrol_schedule_area_complaint_information_uuid']))
        $dto['patrol_schedule_area_complaint_information_id'] = $this->findIdByUuid(PatrolScheduleAreaComplaintInformation::query(), $dto['patrol_schedule_area_complaint_information_uuid']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'photo_uuid' => ['required_without:photo_id', 'uuid', new ExistsUuid(new FileStorage())],
            'photo_id' => ['nullable', 'integer'],
            'patrol_schedule_area_complaint_information_uuid' => [ 'required_without:patrol_schedule_area_complaint_information_id', 'uuid', new ExistsUuid(new PatrolScheduleArea())],
            'patrol_schedule_area_complaint_information_id' => ['nullable', 'integer']
        ];
    }

    public function messages ($dto) {
        return [
            'photo_uuid.required' => "Photo required!",
            'patrol_schedule_area_complaint_information_uuid.required' => "Patrol Schedule Area Complaint required!"
        ];
    }

}



