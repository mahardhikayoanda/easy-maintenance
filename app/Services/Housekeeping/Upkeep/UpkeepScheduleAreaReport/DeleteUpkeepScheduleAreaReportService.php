<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaReport;

use App\Models\Housekeeping\Upkeep\UpkeepScheduleAreaReport;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteUpkeepScheduleAreaReportService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = UpkeepScheduleAreaReport::find($dto['upkeep_schedule_area_report_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Upkeep Schedule Area successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['upkeep_schedule_area_report_uuid']))
            $dto['upkeep_schedule_area_report_id'] = $this->findIdByUuid(UpkeepScheduleAreaReport::query(), $dto['upkeep_schedule_area_report_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'upkeep_schedule_area_report_id' => ['nullable', 'integer', new ExistsId(new UpkeepScheduleAreaReport)],
            'upkeep_schedule_area_report_uuid' => ['required_without:upkeep_schedule_area_report_id', 'uuid', new ExistsUuid(new UpkeepScheduleAreaReport)],

            'version' => ['required', 'integer'],
        ];
    }
}
