<?php
namespace App\Services\Housekeeping\Upkeep\HousekeepingUpkeepSchedule;

use App\Exceptions\CustomException;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\HousekeepingUpkeepSchedule;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddHousekeepingUpkeepScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if ( HousekeepingUpkeepSchedule::where('housekeeping_id', $dto['housekeeping_id'])->where('upkeep_schedule_id', $dto['upkeep_schedule_id'])->first() == null ) {
            HousekeepingUpkeepSchedule::insert([
                'housekeeping_id' => $dto['housekeeping_id'],
                'upkeep_schedule_id' => $dto['upkeep_schedule_id'],
            ]);
            $message = "Housekeeping successfully addded";
        } else {
            throw new CustomException('Housekeeping already assigned', 400);
        }
        $message = "Upkeep Report Condition successfully addded";

        $this->results['message'] = $message;
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        if (isset($dto['upkeep_schedule_uuid']))
        $dto['upkeep_schedule_id'] = $this->findIdByUuid(UpkeepSchedule::query(), $dto['upkeep_schedule_uuid']);

        if (isset($dto['housekeeping_uuid']))
        $dto['housekeeping_id'] = $this->findIdByUuid(User::query(), $dto['housekeeping_uuid']);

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



