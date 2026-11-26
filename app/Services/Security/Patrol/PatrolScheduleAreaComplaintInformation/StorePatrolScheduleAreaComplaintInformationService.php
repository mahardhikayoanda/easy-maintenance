<?php
namespace App\Services\Security\Patrol\PatrolScheduleAreaComplaintInformation;

use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\Security\Patrol\PatrolScheduleAreaComplaintInformation;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StorePatrolScheduleAreaComplaintInformationService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $model = new PatrolScheduleAreaComplaintInformation();

        $model->patrol_schedule_area_id = $dto['patrol_schedule_area_id'];
        $model->problem_note = $dto['problem_note'];
        $model->other_information = $dto['other_information'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['message'] = "Patrol Schedule Area Complaint Information successfully stored";
        $this->results['data'] = $model;
    }

    public function prepare ($dto) {

        if (isset($dto['patrol_schedule_area_uuid'])) {
            $dto['patrol_schedule_area_id'] = $this->findIdByUuid(PatrolScheduleArea::query(), $dto['patrol_schedule_area_uuid']);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'patrol_schedule_area_id' => ['nullable', 'integer', new ExistsId(new PatrolScheduleArea())],
            'patrol_schedule_area_uuid' => ['required_without:site_id', 'uuid', new ExistsUuid(new PatrolScheduleArea())],

            'problem_note' => ['required', 'string'],
            'other_information' => ['nullable', 'string'],
        ];
    }

}
