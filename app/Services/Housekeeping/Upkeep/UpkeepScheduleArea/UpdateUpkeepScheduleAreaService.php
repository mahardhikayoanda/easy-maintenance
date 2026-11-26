<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepScheduleArea;

use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\Housekeeping\MasterData\CheckUpTemplate;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateUpkeepScheduleAreaService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = UpkeepScheduleArea::find($dto['upkeep_schedule_area_id']);

        $model->upkeep_schedule_id = $dto['upkeep_schedule_id'] ?? $model->upkeep_schedule_id;
        $model->area_id = $dto['area_id'] ?? $model->area_id;
        $model->area_location_id = $dto['area_location_id'] ?? $model->area_location_id;
        $model->check_up_template_id = $dto['check_up_template_id'] ?? $model->check_up_template_id;
        $model->housekeeping_id = $dto['housekeeping_id'] ?? $model->housekeeping_id;
        $model->status = $dto['status'] ?? $model->status;
        $model->remark = $dto['remark'] ?? $model->remark ;
        $model->pending_remark = $dto['pending_remark'] ?? $model->pending_remark ;
        $model->reject_remark = $dto['reject_remark'] ?? $model->reject_remark ;
        $model->start_at = $dto['start_at'] ?? $model->start_at ;
        $model->finish_at = $dto['finish_at'] ?? $model->finish_at ;
        $model->approved_at = $dto['approved_at'] ?? $model->approved_at ;
        $model->rejected_at = $dto['rejected_at'] ?? $model->rejected_at ;
        $model->approved_by = $dto['approved_by'] ?? $model->approved_by ;
        $model->rejected_by = $dto['rejected_by'] ?? $model->rejected_by ;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Upkeep Schedule Area successfully updated.';
    }

    public function prepare($dto)
    {
        if (isset($dto['upkeep_schedule_area_uuid'])) {
            $dto['upkeep_schedule_area_id'] = $this->findIdByUuid(UpkeepScheduleArea::query(), $dto['upkeep_schedule_area_uuid']);
        }  

        if (isset($dto['upkeep_schedule_uuid'])) {
            $dto['upkeep_schedule_id'] = $this->findIdByUuid(UpkeepSchedule::query(), $dto['upkeep_schedule_uuid']);
        }

        if (isset($dto['area_uuid'])) {
            $dto['area_id'] = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
        }
        
        if (isset($dto['area_location_uuid'])) {
            $dto['area_location_id'] = $this->findIdByUuid(AreaLocation::query(), $dto['area_location_uuid']);
        }

        if (isset($dto['check_up_template_uuid'])) {
            $dto['check_up_template_id'] = $this->findIdByUuid(CheckUpTemplate::query(), $dto['check_up_template_uuid']);
        }

        if (isset($dto['housekeeping_uuid'])) {
            $dto['housekeeping_id'] = $this->findIdByUuid(User::query(), $dto['housekeeping_uuid']);
        }

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'upkeep_schedule_area_id' => ['nullable', 'integer', new ExistsId(new UpkeepScheduleArea())],
            'upkeep_schedule_area_uuid' => ['required_without:upkeep_schedule_area_id', 'uuid', new ExistsUuid(new UpkeepScheduleArea())],

            'upkeep_schedule_id' => ['nullable', 'integer', new ExistsId(new UpkeepSchedule())],
            'upkeep_schedule_uuid' => ['nullable', 'uuid', new ExistsUuid(new UpkeepSchedule())],

            'area_id' => ['nullable', 'integer', new ExistsId(new Area())],
            'area_uuid' => ['nullable' , 'uuid', new ExistsUuid(new Area())],

            'area_location_id' => ['nullable', 'integer', new ExistsId(new AreaLocation())],
            'area_location_uuid' => ['nullable' , 'uuid', new ExistsUuid(new AreaLocation())],

            'check_up_template_id' => ['nullable', 'integer', new ExistsId(new CheckUpTemplate())],
            'check_up_template_uuid' => ['nullable' , 'uuid', new ExistsUuid(new CheckUpTemplate())],

            'housekeeping_id' => ['nullable', 'integer', new ExistsId(new User())],
            'housekeeping_uuid' => ['nullable' , 'uuid', new ExistsUuid(new User())],

            'remark' => ['nullable', 'string'],
            'pending_remark' => ['nullable', 'string'],
            'reject_remark' => ['nullable', 'string'],
            'start_at' => ['nullable', 'integer'],
            'finish_at' => ['nullable', 'integer'],
            'approved_at' => ['nullable', 'integer'],
            'rejected_at' => ['nullable', 'integer'],
            'approved_by' => ['nullable', 'integer'],
            'rejected_by' => ['nullable', 'integer'],
            'status' => ['nullable', 'integer'],

            'version' => ['required', 'integer'],
        ];
    }
}
