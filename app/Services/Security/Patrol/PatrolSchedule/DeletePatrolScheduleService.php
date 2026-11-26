<?php

namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Models\Security\Patrol\PatrolSchedule;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeletePatrolScheduleService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = PatrolSchedule::find($dto['patrol_schedule_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Patrol Schedule successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['patrol_schedule_uuid']))
            $dto['patrol_schedule_id'] = $this->findIdByUuid(PatrolSchedule::query(), $dto['patrol_schedule_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'patrol_schedule_id' => ['nullable', 'integer', new ExistsId(new PatrolSchedule)],
            'patrol_schedule_uuid' => ['required_without:patrol_schedule_id', 'uuid', new ExistsUuid(new PatrolSchedule)],

            'version' => ['required', 'integer'],
        ];
    }
}
