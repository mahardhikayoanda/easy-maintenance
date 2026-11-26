<?php

namespace App\Services\Security\Patrol\PatrolScheduleAreaReport;

use App\Models\Security\Patrol\PatrolScheduleAreaReport;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeletePatrolScheduleAreaReportService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = PatrolScheduleAreaReport::find($dto['patrol_schedule_area_report_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Patrol Schedule Area successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['patrol_schedule_area_report_uuid']))
            $dto['patrol_schedule_area_report_id'] = $this->findIdByUuid(PatrolScheduleAreaReport::query(), $dto['patrol_schedule_area_report_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'patrol_schedule_area_report_id' => ['nullable', 'integer', new ExistsId(new PatrolScheduleAreaReport)],
            'patrol_schedule_area_report_uuid' => ['required_without:patrol_schedule_area_report_id', 'uuid', new ExistsUuid(new PatrolScheduleAreaReport)],

            'version' => ['required', 'integer'],
        ];
    }
}
