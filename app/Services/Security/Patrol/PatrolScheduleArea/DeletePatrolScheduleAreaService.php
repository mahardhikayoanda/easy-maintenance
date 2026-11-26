<?php

namespace App\Services\Security\Patrol\PatrolScheduleArea;

use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeletePatrolScheduleAreaService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = PatrolScheduleArea::find($dto['patrol_schedule_area_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Patrol Schedule Area successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['patrol_schedule_area_uuid']))
            $dto['patrol_schedule_area_id'] = $this->findIdByUuid(PatrolScheduleArea::query(), $dto['patrol_schedule_area_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'patrol_schedule_area_id' => ['nullable', 'integer', new ExistsId(new PatrolScheduleArea)],
            'patrol_schedule_area_uuid' => ['required_without:patrol_schedule_area_id', 'uuid', new ExistsUuid(new PatrolScheduleArea)],

            'version' => ['required', 'integer'],
        ];
    }
}
