<?php
namespace App\Services\Housekeeping\Upkeep\HousekeepingUpkeepSchedule;

use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\HousekeepingUpkeepSchedule;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveHousekeepingUpkeepScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        HousekeepingUpkeepSchedule::where('upkeep_schedule_id', $dto['upkeep_schedule_id'])
        ->where('housekeeping_id', $dto['housekeeping_id'])
        ->delete();

        $this->results['data'] = [];
        $this->results['message'] = "Housekeeping successfully removed from Upkeep Schedule";
    }


    private function prepare ($dto) {
        if (isset($dto['upkeep_schedule_uuid']))
        $dto['upkeep_schedule_id'] = $this->findIdByUuid(UpkeepSchedule::query(), $dto['upkeep_schedule_uuid']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'upkeep_schedule_uuid' => [ 'required_without:upkeep_schedule_id', 'uuid', new ExistsUuid(new UpkeepSchedule())],
            'upkeep_schedule_id' => ['nullable', 'integer'],
            'housekeeping_uuid' => [ 'required_without:housekeeping_id', 'uuid', new ExistsUuid(new User())],
            'housekeeping_id' => ['nullable', 'integer'],
        ];
    }

}



