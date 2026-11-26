<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Models\Housekeeping\Upkeep\UpkeepRecurrenceType;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\UpkeepTitle;
use App\Models\Housekeeping\Upkeep\UpkeepType;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateUpkeepScheduleService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = UpkeepSchedule::find($dto['upkeep_schedule_id']);

        $model->site_id = $dto['site_id'] ?? $model->site_id;
        $model->manager_id = $dto['manager_id'] ?? $model->manager_id;
        $model->upkeep_title_id = $dto['upkeep_title_id'] ?? $model->upkeep_title_id;
        $model->upkeep_type_id = $dto['upkeep_type_id'] ?? $model->upkeep_type_id;
        $model->upkeep_no = $dto['upkeep_no'] ?? $model->upkeep_no;
        $model->datetime = $dto['datetime'] ?? $model->datetime;
        $model->start_datetime = $dto['start_datetime'] ?? $model->start_datetime;
        $model->end_datetime = $dto['end_datetime'] ?? $model->end_datetime;
        $model->status = $dto['status'] ?? $model->status;
        $model->is_verified = $dto['is_verified'] ?? $model->is_verified;
        $model->is_pending = $dto['is_pending'] ?? $model->is_pending;
        $model->reject_remark = $dto['reject_remark'] ?? $model->reject_remark;
        $model->approved_by = $dto['approved_by'] ?? $model->approved_by;
        $model->rejected_by = $dto['rejected_by'] ?? $model->rejected_by;
        $model->approved_at = $dto['approved_at'] ?? $model->approved_at;
        $model->rejected_at = $dto['rejected_at'] ?? $model->rejected_at;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Upkeep Schedule successfully updated.';
    }

    public function prepare($dto)
    {
        if (isset($dto['upkeep_schedule_uuid'])) {
            $dto['upkeep_schedule_id'] = $this->findIdByUuid(UpkeepSchedule::query(), $dto['upkeep_schedule_uuid']);
        }  

        if (isset($dto['site_uuid'])) {
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        }
        
        if (isset($dto['manager_uuid'])) {
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        if (isset($dto['upkeep_type_uuid'])) {
            $dto['upkeep_type_id'] = $this->findIdByUuid(UpkeepType::query(), $dto['upkeep_type_uuid']);
        }

        if (isset($dto['upkeep_title_uuid'])) {
            $dto['upkeep_title_id'] = $this->findIdByUuid(UpkeepTitle::query(), $dto['upkeep_title_uuid']);
        }

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'upkeep_schedule_id' => ['nullable', 'integer', new ExistsId(new UpkeepSchedule())],
            'upkeep_schedule_uuid' => ['required_without:upkeep_schedule_id', 'uuid', new ExistsUuid(new UpkeepSchedule())],

            'site_id' => ['nullable', 'integer', new ExistsId(new Site())],
            'site_uuid' => ['nullable', 'uuid', new ExistsUuid(new Site())],

            'manager_id' => ['nullable', 'integer', new ExistsId(new User())],
            'manager_uuid' => ['nullable' , 'uuid', new ExistsUuid(new User())],

            'upkeep_title_id' => ['nullable', 'integer', new ExistsId(new UpkeepTitle())],
            'upkeep_title_uuid' => ['nullable' , 'uuid', new ExistsUuid(new UpkeepTitle())],

            'upkeep_type_id' => ['nullable', 'integer', new ExistsId(new UpkeepType())],
            'upkeep_type_uuid' => ['nullable' , 'uuid', new ExistsUuid(new UpkeepType())],

            'upkeep_no' => ['nullable', 'string'],
            'datetime' => ['nullable', 'integer'],
            'start_datetime' => ['nullable', 'integer'],
            'end_datetime' => ['nullable', 'integer'],
            'status' => ['nullable', 'integer'],
            'reject_remark' => ['nullable', 'string'],
            'approved_at' => ['nullable', 'integer'],
            'rejected_at' => ['nullable', 'integer'],
            'approved_by' => ['nullable', 'integer'],
            'rejected_by' => ['nullable', 'integer'],

            'version' => ['required', 'integer'],
        ];
    }
}
