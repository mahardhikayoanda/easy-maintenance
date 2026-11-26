<?php
namespace App\Services\Security\Patrol\PatrolScheduleArea;

use App\Models\Security\MasterData\Area;
use App\Models\Security\MasterData\AreaLocation;
use App\Models\Security\MasterData\CheckUpTemplate;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StorePatrolScheduleAreaService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $model = new PatrolScheduleArea();

        $model->patrol_schedule_id = $dto['patrol_schedule_id'];
        $model->area_id = $dto['area_id'];
        $model->area_location_id = $dto['area_location_id'];
        $model->check_up_template_id = $dto['check_up_template_id'];
        $model->security_id = $dto['security_id'] ?? null;
        $model->status = $dto['status'];
        $model->remark = $dto['remark'] ?? null;
        $model->pending_remark = $dto['pending_remark'] ?? null;
        $model->reject_remark = $dto['reject_remark'] ?? null;
        $model->start_at = $dto['start_at'] ?? null;
        $model->finish_at = $dto['finish_at'] ?? null;
        $model->approved_at = $dto['approved_at'] ?? null;
        $model->rejected_at = $dto['rejected_at'] ?? null;
        $model->approved_by = $dto['is_verified'] ?? null;
        $model->rejected_by = $dto['rejected_by'] ?? null;


        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['message'] = "Patrol Schedule Area successfully stored";
        $this->results['data'] = $model;
    }

    public function prepare ($dto) {
        if (isset($dto['patrol_schedule_uuid'])) {
            $dto['patrol_schedule_id'] = $this->findIdByUuid(PatrolSchedule::query(), $dto['patrol_schedule_uuid']);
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

        if (isset($dto['security_uuid'])) {
            $dto['security_id'] = $this->findIdByUuid(User::query(), $dto['security_uuid']);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'patrol_schedule_id' => ['nullable', 'integer', new ExistsId(new PatrolSchedule())],
            'patrol_schedule_uuid' => ['required_without:patrol_schedule_id', 'uuid', new ExistsUuid(new PatrolSchedule())],

            'area_id' => ['nullable', 'integer', new ExistsId(new Area())],
            'area_uuid' => ['required_without:area_id' , 'uuid', new ExistsUuid(new Area())],

            'area_location_id' => ['nullable', 'integer', new ExistsId(new AreaLocation())],
            'area_location_uuid' => ['required_without:area_location_id' , 'uuid', new ExistsUuid(new AreaLocation())],

            'check_up_template_id' => ['nullable', 'integer', new ExistsId(new CheckUpTemplate())],
            'check_up_template_uuid' => ['required_without:check_up_template_id' , 'uuid', new ExistsUuid(new CheckUpTemplate())],

            'security_id' => ['nullable', 'integer', new ExistsId(new User())],
            'security_uuid' => ['nullable' , 'uuid', new ExistsUuid(new User())],

            'remark' => ['nullable', 'string'],
            'pending_remark' => ['nullable', 'string'],
            'reject_remark' => ['nullable', 'string'],
            'start_at' => ['nullable', 'integer'],
            'finish_at' => ['nullable', 'integer'],
            'approved_at' => ['nullable', 'integer'],
            'rejected_at' => ['nullable', 'integer'],
            'approved_by' => ['nullable', 'integer'],
            'rejected_by' => ['nullable', 'integer'],
            'status' => ['required', 'integer'],
        ];
    }

}
