<?php
namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\PatrolTitle;
use App\Models\Security\Patrol\PatrolType;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StorePatrolScheduleService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $model = new PatrolSchedule();

        $model->site_id = $dto['site_id'];
        $model->manager_id = $dto['manager_id'] ?? null;
        $model->patrol_title_id = $dto['patrol_title_id'] ?? null;
        $model->patrol_type_id = $dto['patrol_type_id'];
        $model->patrol_no = $dto['patrol_no'];
        $model->datetime = $dto['datetime'];
        $model->start_datetime = $dto['start_datetime'] ?? null;
        $model->end_datetime = $dto['end_datetime'] ?? null;
        $model->status = $dto['status'];
        $model->is_verified = $dto['is_verified'] ?? true;
        $model->is_pending = $dto['is_pending'] ?? false;
        $model->end_datetime = $dto['end_datetime'] ?? null;
        $model->reject_remark = $dto['reject_remark'] ?? null;
        $model->approved_by = $dto['approved_by'] ?? null;
        $model->rejected_by = $dto['rejected_by'] ?? null;
        $model->approved_at = $dto['approved_at'] ?? null;
        $model->rejected_at = $dto['rejected_at'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['message'] = "Patrol Schedule successfully stored";
        $this->results['data'] = $model;
    }

    public function prepare ($dto) {
        if (isset($dto['site_uuid'])) {
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        }

        if (isset($dto['manager_uuid'])) {
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        if (isset($dto['patrol_type_uuid'])) {
            $dto['patrol_type_id'] = $this->findIdByUuid(PatrolType::query(), $dto['patrol_type_uuid']);
        }

        if (isset($dto['patrol_title_uuid'])) {
            $dto['patrol_title_id'] = $this->findIdByUuid(PatrolTitle::query(), $dto['patrol_title_uuid']);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_id' => ['nullable', 'integer', new ExistsId(new Site())],
            'site_uuid' => ['required_without:site_id', 'uuid', new ExistsUuid(new Site())],

            'manager_id' => ['nullable', 'integer', new ExistsId(new User())],
            'manager_uuid' => ['required_without:manager_id' , 'uuid', new ExistsUuid(new User())],

            'patrol_title_id' => ['nullable', 'integer', new ExistsId(new PatrolTitle())],
            'patrol_title_uuid' => ['required_without:patrol_title_id' , 'uuid', new ExistsUuid(new PatrolTitle())],

            'patrol_type_id' => ['nullable', 'integer', new ExistsId(new PatrolType())],
            'patrol_type_uuid' => ['required_without:patrol_type_id' , 'uuid', new ExistsUuid(new PatrolType())],

            'patrol_no' => ['required', 'string'],
            'datetime' => ['required', 'integer'],
            'start_datetime' => ['nullable', 'integer'],
            'end_datetime' => ['nullable', 'integer'],
            'status' => ['required', 'integer'],
            'reject_remark' => ['nullable', 'string'],
            'approved_at' => ['nullable', 'integer'],
            'rejected_at' => ['nullable', 'integer'],
            'approved_by' => ['nullable', 'integer'],
            'rejected_by' => ['nullable', 'integer'],
        ];
    }

}
