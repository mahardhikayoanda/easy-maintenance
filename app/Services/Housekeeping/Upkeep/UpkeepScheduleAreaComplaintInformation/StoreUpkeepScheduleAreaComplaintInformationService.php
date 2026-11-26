<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintInformation;

use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintInformation;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreUpkeepScheduleAreaComplaintInformationService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $model = new UpkeepScheduleAreaComplaintInformation();

        $model->upkeep_schedule_area_id = $dto['upkeep_schedule_area_id'];
        $model->problem_note = $dto['problem_note'];
        $model->other_information = $dto['other_information'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['message'] = "Upkeep Schedule Area Complaint Information successfully stored";
        $this->results['data'] = $model;
    }

    public function prepare ($dto) {

        if (isset($dto['upkeep_schedule_area_uuid'])) {
            $dto['upkeep_schedule_area_id'] = $this->findIdByUuid(UpkeepScheduleArea::query(), $dto['upkeep_schedule_area_uuid']);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'upkeep_schedule_area_id' => ['nullable', 'integer', new ExistsId(new UpkeepScheduleArea())],
            'upkeep_schedule_area_uuid' => ['required_without:site_id', 'uuid', new ExistsUuid(new UpkeepScheduleArea())],

            'problem_note' => ['required', 'string'],
            'other_information' => ['nullable', 'string'],
        ];
    }

}
