<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepComplaint;

use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class CreateComplaintUpkeepInformationService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $info = app('StoreUpkeepScheduleAreaComplaintInformationService')->execute([
            'upkeep_schedule_area_uuid' => $dto['upkeep_schedule_area_uuid'],
            'problem_note' => $dto['problem_note'],
            'other_information' => $dto['other_information'] ?? null,
        ], true);

        
        if (count($dto['photo_uuids']) > 0){
            foreach ($dto['photo_uuids'] as $uuid) {
                app('AddUpkeepScheduleAreaComplaintImageService')->execute([
                    'photo_uuid' => $uuid,
                    'upkeep_schedule_area_complaint_information_uuid' => $info['data']->uuid
                ], true);
            }    
        }

        $this->results['data'] = $info['data'];
        $this->results['message'] = "Complaint Upkeep Schedule successfully created";
    }

    public function prepare ($dto) {
        $dto['photo_uuids'] = [];
        if (isset($dto['photo']) and $dto['photo'] != ''){
            $dto['photo_uuids'] = explode(',', $dto['photo']);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'upkeep_schedule_area_uuid' => ['required', 'uuid', new ExistsUuid(new UpkeepScheduleArea())],
            'problem_note' => ['required', 'string'],
            'other_information' => ['nullable', 'string'],

            'photo' => ['required', 'string'],

        ];
    }

}
