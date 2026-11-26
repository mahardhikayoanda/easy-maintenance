<?php
namespace App\Services\Security\Patrol\PatrolReportCondition;

use App\Models\Security\Patrol\PatrolReportCondition;
use App\Models\Security\Patrol\PatrolScheduleAreaReport;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddPatrolReportConditionService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        PatrolReportCondition::insert([
            'patrol_schedule_area_report_id' => $dto['patrol_schedule_area_report_id'],
            'condition' => $dto['condition'],
            'index' => $dto['index'],
            'is_checked' => $dto['is_checked'] ?? false,
        ]);
        $message = "Patrol Report Condition successfully addded";

        $this->results['message'] = $message;
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        if (isset($dto['patrol_schedule_area_report_uuid']))
        $dto['patrol_schedule_area_report_id'] = $this->findIdByUuid(PatrolScheduleAreaReport::query(), $dto['patrol_schedule_area_report_uuid']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'patrol_schedule_area_report_uuid' => [ 'required_without:patrol_schedule_area_report_id', 'uuid', new ExistsUuid(new PatrolScheduleAreaReport())],
            'patrol_schedule_area_report_id' => ['nullable', 'integer'],
            'condition' => ['required', 'string'],
            'index' => ['required', 'integer'],
            'is_checked' => ['required', 'boolean'],
        ];
    }

    public function messages ($dto) {
        return [
            'patrol_schedule_area_report_uuid.required' => "Patrol Schedule Area Report required!"
        ];
    }

}



