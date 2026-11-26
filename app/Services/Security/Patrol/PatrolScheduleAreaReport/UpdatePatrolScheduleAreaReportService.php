<?php

namespace App\Services\Security\Patrol\PatrolScheduleAreaReport;

use App\Models\Security\MasterData\CheckUpItem;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\Security\Patrol\PatrolScheduleAreaReport;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdatePatrolScheduleAreaReportService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = PatrolScheduleAreaReport::find($dto['patrol_schedule_area_report_id']);

        $model->patrol_schedule_area_id = $dto['patrol_schedule_area_id'] ?? $model->patrol_schedule_area_id;
        $model->check_up_item_id = $dto['check_up_item_id'] ?? $model->check_up_item_id;
        $model->title = $dto['title'] ?? $model->title;
        $model->code = $dto['code'] ?? $model->code;
        $model->description = $dto['description'] ?? $model->description;;
        $model->remark = $dto['remark'] ?? $model->remark;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Patrol Schedule Area Report successfully updated.';
    }

    public function prepare($dto)
    {
        if (isset($dto['patrol_schedule_area_report_uuid'])) {
            $dto['patrol_schedule_area_report_id'] = $this->findIdByUuid(PatrolScheduleAreaReport::query(), $dto['patrol_schedule_area_report_uuid']);
        }  

        if (isset($dto['patrol_schedule_area_uuid'])) {
            $dto['patrol_schedule_area_id'] = $this->findIdByUuid(PatrolScheduleArea::query(), $dto['patrol_schedule_area_uuid']);
        }  
        
        if (isset($dto['check_up_item_uuid'])) {
            $dto['check_up_item_id'] = $this->findIdByUuid(CheckUpItem::query(), $dto['check_up_item_uuid']);
        }

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'patrol_schedule_area_report_id' => ['nullable', 'integer', new ExistsId(new PatrolScheduleAreaReport())],
            'patrol_schedule_area_report_uuid' => ['required_without:patrol_schedule_area_report_id', 'uuid', new ExistsUuid(new PatrolScheduleAreaReport())],

            'patrol_schedule_area_id' => ['nullable', 'integer', new ExistsId(new PatrolScheduleArea())],
            'patrol_schedule_area_uuid' => ['nullable', 'uuid', new ExistsUuid(new PatrolScheduleArea())],

            'check_up_item_id' => ['nullable', 'integer', new ExistsId(new CheckUpItem())],
            'check_up_item_uuid' => ['nullable' , 'uuid', new ExistsUuid(new CheckUpItem())],

            'title' => ['nullable', 'string'],
            'code' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'remark' => ['nullable', 'string'],
            'version' => ['required', 'integer'],
        ];
    }
}
