<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteUpkeepScheduleService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = UpkeepSchedule::find($dto['upkeep_schedule_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Upkeep Schedule successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['upkeep_schedule_uuid']))
            $dto['upkeep_schedule_id'] = $this->findIdByUuid(UpkeepSchedule::query(), $dto['upkeep_schedule_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'upkeep_schedule_id' => ['nullable', 'integer', new ExistsId(new UpkeepSchedule)],
            'upkeep_schedule_uuid' => ['required_without:upkeep_schedule_id', 'uuid', new ExistsUuid(new UpkeepSchedule)],

            'version' => ['required', 'integer'],
        ];
    }
}
