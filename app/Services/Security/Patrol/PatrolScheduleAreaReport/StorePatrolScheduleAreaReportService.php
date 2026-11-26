<?php
namespace App\Services\Security\Patrol\PatrolScheduleAreaReport;

use App\Models\Security\MasterData\CheckUpItem;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\Security\Patrol\PatrolScheduleAreaReport;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StorePatrolScheduleAreaReportService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $model = new PatrolScheduleAreaReport();

        $model->patrol_schedule_area_id = $dto['patrol_schedule_area_id'];
        $model->check_up_item_id = $dto['check_up_item_id'];
        $model->title = $dto['title'];
        $model->code = $dto['code'] ?? null;
        $model->description = $dto['description'] ?? null;
        $model->remark = $dto['remark'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['message'] = "Patrol Schedule Area Report successfully stored";
        $this->results['data'] = $model;
    }

    public function prepare ($dto) {
        if (isset($dto['patrol_schedule_area_uuid'])) {
            $dto['patrol_schedule_area_id'] = $this->findIdByUuid(PatrolScheduleArea::query(), $dto['patrol_schedule_area_uuid']);
        }

        if (isset($dto['check_up_item_uuid'])) {
            $dto['check_up_item_id'] = $this->findIdByUuid(CheckUpItem::query(), $dto['check_up_item_uuid']);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'patrol_schedule_area_id' => ['nullable', 'integer', new ExistsId(new PatrolScheduleArea())],
            'patrol_schedule_area_uuid' => ['required_without:patrol_schedule_area_id', 'uuid', new ExistsUuid(new PatrolScheduleArea())],

            'check_up_item_id' => ['nullable', 'integer', new ExistsId(new CheckUpItem())],
            'check_up_item_uuid' => ['required_without:check_up_item_id' , 'uuid', new ExistsUuid(new CheckUpItem())],

            'title' => ['required', 'string'],
            'code' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'remark' => ['nullable', 'string'],
            
        ];
    }

}
