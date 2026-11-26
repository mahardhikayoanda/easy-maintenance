<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Helpers\Generate;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\UpkeepTitle;
use App\Models\Housekeeping\Upkeep\UpkeepType;
use App\Models\Site;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class CreateUpkeepScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $schedule = app('StoreUpkeepScheduleService')->execute([
            'site_uuid' => $dto['site_uuid'],
            'manager_uuid' => $dto['manager_uuid'],
            'upkeep_title_uuid' => $dto['upkeep_tite_uuid'],
            'upkeep_type_uuid' => $dto['upkeep_type_uuid'],
            'upkeep_no' => $dto['upkeep_no'],
            'datetime' => (int) $dto['datetime'],
            'status' => 1,
        ],true);

        // store per area location
        foreach ($dto['area_locations'] as $area_location){
            foreach ($area_location['area_housekeeping'] as $item) {
                app('CreateUpkeepScheduleAreaService')->execute([
                    'upkeep_schedule_uuid' => $schedule['data']->uuid,
                    'area_uuid' => $item['area_uuid'],
                    'area_location_uuid' => $area_location['uuid'],
                    'housekeepings' => $item['housekeepings']
                ], true);
            }
        }

        $this->results['data'] = $schedule['data'];
        $this->results['message'] = "Upkeep Schedule successfully created";
    }

    public function prepare ($dto) {
        $dto['upkeep_no'] = Generate::generateOrderNumber(UpkeepSchedule::count()+1,7);
        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_uuid' => ['required', 'uuid', new ExistsUuid(new Site())],
            'manager_uuid' => ['required' , 'uuid', new ExistsUuid(new User())],
            'upkeep_title_uuid' => ['required' , 'uuid', new ExistsUuid(new UpkeepTitle())],
            'upkeep_type_uuid' => ['required' , 'uuid', new ExistsUuid(new UpkeepType())],
            'datetime' => ['required', 'integer']
        ];
    }

}
