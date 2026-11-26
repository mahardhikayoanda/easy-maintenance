<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintImage;

use App\Exceptions\CustomException;
use App\Models\FileStorage;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintImage;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintInformation;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddUpkeepScheduleAreaComplaintImageService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if ( UpkeepScheduleAreaComplaintImage::where('photo_id', $dto['photo_id'])->where('upkeep_schedule_area_complaint_information_id', $dto['upkeep_schedule_area_complaint_information_id'])->first() == null ) {
            UpkeepScheduleAreaComplaintImage::insert([
                'photo_id' => $dto['photo_id'],
                'upkeep_schedule_area_complaint_information_id' => $dto['upkeep_schedule_area_complaint_information_id'],
            ]);
            FileStorage::find($dto['photo_id'])->update(['is_used' => true]);
            
            $message = "Photo successfully addded";
        } else {
            throw new CustomException('Photo already assigned', 400);
        }

        $this->results['message'] = $message;
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        if (isset($dto['photo_uuid']))
        $dto['photo_id'] = $this->findIdByUuid(FileStorage::query(), $dto['photo_uuid']);

        if (isset($dto['upkeep_schedule_area_complaint_information_uuid']))
        $dto['upkeep_schedule_area_complaint_information_id'] = $this->findIdByUuid(UpkeepScheduleAreaComplaintInformation::query(), $dto['upkeep_schedule_area_complaint_information_uuid']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'photo_uuid' => ['required_without:photo_id', 'uuid', new ExistsUuid(new FileStorage())],
            'photo_id' => ['nullable', 'integer'],
            'upkeep_schedule_area_complaint_information_uuid' => [ 'required_without:upkeep_schedule_area_complaint_information_id', 'uuid', new ExistsUuid(new UpkeepScheduleAreaComplaintInformation())],
            'upkeep_schedule_area_complaint_information_id' => ['nullable', 'integer']
        ];
    }

    public function messages ($dto) {
        return [
            'photo_uuid.required' => "Photo required!",
            'upkeep_schedule_area_complaint_information_uuid.required' => "Upkeep Schedule Area Complaint required!"
        ];
    }

}



