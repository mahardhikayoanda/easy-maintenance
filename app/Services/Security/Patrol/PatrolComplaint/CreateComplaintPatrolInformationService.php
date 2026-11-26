<?php
namespace App\Services\Security\Patrol\PatrolComplaint;

use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class CreateComplaintPatrolInformationService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $info = app('StorePatrolScheduleAreaComplaintInformationService')->execute([
            'patrol_schedule_area_uuid' => $dto['patrol_schedule_area_uuid'],
            'problem_note' => $dto['problem_note'],
            'other_information' => $dto['other_information'] ?? null,
        ], true);

        
        if (count($dto['photo_uuids']) > 0){
            foreach ($dto['photo_uuids'] as $uuid) {
                app('AddPatrolScheduleAreaComplaintImageService')->execute([
                    'photo_uuid' => $uuid,
                    'patrol_schedule_area_complaint_information_uuid' => $info['data']->uuid
                ], true);
            }    
        }

        $this->results['data'] = $info['data'];
        $this->results['message'] = "Complaint Patrol Schedule successfully created";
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
            'patrol_schedule_area_uuid' => ['required', 'uuid', new ExistsUuid(new PatrolScheduleArea())],
            'problem_note' => ['required', 'string'],
            'other_information' => ['nullable', 'string'],

            'photo' => ['nullable', 'string'],

        ];
    }

}
