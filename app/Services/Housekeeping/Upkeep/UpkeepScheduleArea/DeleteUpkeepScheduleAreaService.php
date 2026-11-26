<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepScheduleArea;

use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteUpkeepScheduleAreaService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = UpkeepScheduleArea::find($dto['upkeep_schedule_area_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Upkeep Schedule Area successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['upkeep_schedule_area_uuid']))
            $dto['upkeep_schedule_area_id'] = $this->findIdByUuid(UpkeepScheduleArea::query(), $dto['upkeep_schedule_area_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'upkeep_schedule_area_id' => ['nullable', 'integer', new ExistsId(new UpkeepScheduleArea)],
            'upkeep_schedule_area_uuid' => ['required_without:upkeep_schedule_area_id', 'uuid', new ExistsUuid(new UpkeepScheduleArea)],

            'version' => ['required', 'integer'],
        ];
    }
}
