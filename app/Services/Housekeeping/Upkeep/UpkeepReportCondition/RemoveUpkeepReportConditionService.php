<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepReportCondition;

use App\Models\Housekeeping\Upkeep\UpkeepReportCondition;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleAreaReport;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveUpkeepReportConditionService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        UpkeepReportCondition::where('upkeep_schedule_area_report_id', $dto['upkeep_schedule_area_report_id'])->delete();

        $this->results['data'] = [];
        $this->results['message'] = "Photo successfully removed from Upkeep Schedule Area Report";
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
        ];
    }

    public function messages ($dto) {
        return [
            'upkeep_schedule_area_report_uuid.required' => "Upkeep Schedule Area Report required!"
        ];
    }

}



