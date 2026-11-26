<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintInformation;

use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintInformation;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateUpkeepScheduleAreaComplaintInformationService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = UpkeepScheduleAreaComplaintInformation::find($dto['upkeep_complaint_information_id']);

        $model->upkeep_schedule_area_id = $dto['upkeep_schedule_area_id'] ?? $model->upkeep_schedule_area_id;
        $model->problem_note = $dto['problem_note'] ?? $model->problem_note;
        $model->other_information = $dto['other_information'] ?? $model->other_information;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Upkeep Schedule Area Complaint Information  successfully updated.';
    }

    public function prepare($dto)
    {
        if (isset($dto['upkeep_complaint_information_uuid'])) {
            $dto['upkeep_complaint_information_id'] = $this->findIdByUuid(UpkeepScheduleAreaComplaintInformation::query(), $dto['upkeep_complaint_information_uuid']);
        }

        if (isset($dto['upkeep_schedule_area_uuid'])) {
            $dto['upkeep_schedule_area_id'] = $this->findIdByUuid(UpkeepScheduleArea::query(), $dto['upkeep_schedule_area_uuid']);
        }
        return $dto;
    }

    public function rules($dto)
    {
        return [
            'upkeep_complaint_information_id' => ['nullable', 'integer', new ExistsId(new UpkeepScheduleAreaComplaintInformation())],
            'upkeep_complaint_information_uuid' => ['required_without:upkeep_complaint_information_id', 'uuid', new ExistsUuid(new UpkeepScheduleAreaComplaintInformation())],

            'upkeep_schedule_area_id' => ['nullable', 'integer', new ExistsId(new UpkeepScheduleArea())],
            'upkeep_schedule_area_uuid' => ['required_without:site_id', 'uuid', new ExistsUuid(new UpkeepScheduleArea())],

            'problem_note' => ['required', 'string'],
            'other_information' => ['nullable', 'string'],

            'version' => ['required', 'integer'],
        ];
    }
}
