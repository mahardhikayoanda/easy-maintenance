<?php

namespace App\Services\Security\Patrol\PatrolScheduleAreaComplaintInformation;

use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\Security\Patrol\PatrolScheduleAreaComplaintInformation;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdatePatrolScheduleAreaComplaintInformationService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = PatrolScheduleAreaComplaintInformation::find($dto['patrol_complaint_information_id']);

        $model->patrol_schedule_area_id = $dto['patrol_schedule_area_id'] ?? $model->patrol_schedule_area_id;
        $model->problem_note = $dto['problem_note'] ?? $model->problem_note;
        $model->other_information = $dto['other_information'] ?? $model->other_information;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Patrol Schedule Area Complaint Information  successfully updated.';
    }

    public function prepare($dto)
    {
        if (isset($dto['patrol_complaint_information_uuid'])) {
            $dto['patrol_complaint_information_id'] = $this->findIdByUuid(PatrolScheduleAreaComplaintInformation::query(), $dto['patrol_complaint_information_uuid']);
        }

        if (isset($dto['patrol_schedule_area_uuid'])) {
            $dto['patrol_schedule_area_id'] = $this->findIdByUuid(PatrolScheduleArea::query(), $dto['patrol_schedule_area_uuid']);
        }
        return $dto;
    }

    public function rules($dto)
    {
        return [
            'patrol_complaint_information_id' => ['nullable', 'integer', new ExistsId(new PatrolScheduleAreaComplaintInformation())],
            'patrol_complaint_information_uuid' => ['required_without:patrol_complaint_information_id', 'uuid', new ExistsUuid(new PatrolScheduleAreaComplaintInformation())],

            'patrol_schedule_area_id' => ['nullable', 'integer', new ExistsId(new PatrolScheduleArea())],
            'patrol_schedule_area_uuid' => ['required_without:site_id', 'uuid', new ExistsUuid(new PatrolScheduleArea())],

            'problem_note' => ['required', 'string'],
            'other_information' => ['nullable', 'string'],

            'version' => ['required', 'integer'],
        ];
    }
}
