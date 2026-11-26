<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepReportCondition;

use App\Models\Housekeeping\Upkeep\UpkeepReportCondition;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleAreaReport;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddUpkeepReportConditionService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        UpkeepReportCondition::insert([
            'upkeep_schedule_area_report_id' => $dto['upkeep_schedule_area_report_id'],
            'condition' => $dto['condition'],
            'index' => $dto['index'],
            'is_checked' => $dto['is_checked'] ?? false,
        ]);
        $message = "Upkeep Report Condition successfully addded";

        $this->results['message'] = $message;
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        if (isset($dto['upkeep_schedule_area_report_uuid']))
        $dto['upkeep_schedule_area_report_id'] = $this->findIdByUuid(UpkeepScheduleAreaReport::query(), $dto['upkeep_schedule_area_report_uuid']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'upkeep_schedule_area_report_uuid' => [ 'required_without:upkeep_schedule_area_report_id', 'uuid', new ExistsUuid(new UpkeepScheduleAreaReport())],
            'upkeep_schedule_area_report_id' => ['nullable', 'integer'],
            'condition' => ['required', 'string'],
            'index' => ['required', 'integer'],
            'is_checked' => ['required', 'boolean'],
        ];
    }

    public function messages ($dto) {
        return [
            'upkeep_schedule_area_report_uuid.required' => "Upkeep Schedule Area Report required!"
        ];
    }

}



