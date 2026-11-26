<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaReport;

use App\Models\Housekeeping\MasterData\CheckUpItem;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleAreaReport;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateUpkeepScheduleAreaReportService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = UpkeepScheduleAreaReport::find($dto['upkeep_schedule_area_report_id']);

        $model->upkeep_schedule_area_id = $dto['upkeep_schedule_area_id'] ?? $model->upkeep_schedule_area_id;
        $model->check_up_item_id = $dto['check_up_item_id'] ?? $model->check_up_item_id;
        $model->title = $dto['title'] ?? $model->title;
        $model->code = $dto['code'] ?? $model->code;
        $model->description = $dto['description'] ?? $model->description;;
        $model->remark = $dto['remark'] ?? $model->remark;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Upkeep Schedule Area Report successfully updated.';
    }

    public function prepare($dto)
    {
        if (isset($dto['upkeep_schedule_area_report_uuid'])) {
            $dto['upkeep_schedule_area_report_id'] = $this->findIdByUuid(UpkeepScheduleAreaReport::query(), $dto['upkeep_schedule_area_report_uuid']);
        }  

        if (isset($dto['upkeep_schedule_area_uuid'])) {
            $dto['upkeep_schedule_area_id'] = $this->findIdByUuid(UpkeepScheduleArea::query(), $dto['upkeep_schedule_area_uuid']);
        }  
        
        if (isset($dto['check_up_item_uuid'])) {
            $dto['check_up_item_id'] = $this->findIdByUuid(CheckUpItem::query(), $dto['check_up_item_uuid']);
        }

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'upkeep_schedule_area_report_id' => ['nullable', 'integer', new ExistsId(new UpkeepScheduleAreaReport())],
            'upkeep_schedule_area_report_uuid' => ['required_without:upkeep_schedule_area_report_id', 'uuid', new ExistsUuid(new UpkeepScheduleAreaReport())],

            'upkeep_schedule_area_id' => ['nullable', 'integer', new ExistsId(new UpkeepScheduleArea())],
            'upkeep_schedule_area_uuid' => ['nullable', 'uuid', new ExistsUuid(new UpkeepScheduleArea())],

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
