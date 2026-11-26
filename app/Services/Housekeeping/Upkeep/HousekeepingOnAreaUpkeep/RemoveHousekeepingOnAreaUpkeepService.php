<?php
namespace App\Services\Housekeeping\Upkeep\HousekeepingOnAreaUpkeep;

use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Models\Housekeeping\Upkeep\HousekeepingOnAreaUpkeep;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveHousekeepingOnAreaUpkeepService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        HousekeepingOnAreaUpkeep::where('housekeeping_id',$dto['housekeeping_id'])->where('upkeep_schedule_area_id', $dto['upkeep_schedule_area_id'])->delete();

        $this->results['data'] = [];
        $this->results['message'] = "Housekeeping successfully removed from Upkeep Area";
    }


    private function prepare ($dto) {
        if (isset($dto['housekeeping_uuid']))
        $dto['housekeeping_id'] = $this->findIdByUuid(User::query(), $dto['housekeeping_uuid']);

        if (isset($dto['upkeep_schedule_area_uuid']))
        $dto['upkeep_schedule_area_id'] = $this->findIdByUuid(UpkeepScheduleArea::query(), $dto['upkeep_schedule_area_uuid']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'housekeeping_uuid' => ['required_without:housekeeping_id', 'uuid', new ExistsUuid(new User())],
            'housekeeping_id' => ['nullable', 'integer'],
            'upkeep_schedule_area_uuid' => [ 'required_without:upkeep_schedule_area_id', 'uuid', new ExistsUuid(new UpkeepScheduleArea())],
            'upkeep_schedule_area_id' => ['nullable', 'integer']
        ];
    }

    public function messages ($dto) {
        return [
            'housekeeping_uuid.required' => "Housekeeping required!",
            'upkeep_schedule_area_uuid.required' => "Upkeep Schedule Area required!"
        ];
    }

}



