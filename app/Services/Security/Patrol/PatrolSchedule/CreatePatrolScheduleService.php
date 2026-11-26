<?php
namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Helpers\Generate;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\PatrolTitle;
use App\Models\Security\Patrol\PatrolType;
use App\Models\Site;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class CreatePatrolScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $schedule = app('StorePatrolScheduleService')->execute([
            'site_uuid' => $dto['site_uuid'],
            'manager_uuid' => $dto['manager_uuid'],
            'patrol_title_uuid' => $dto['patrol_tite_uuid'],
            'patrol_type_uuid' => $dto['patrol_type_uuid'],
            'patrol_no' => $dto['patrol_no'],
            'datetime' => (int) $dto['datetime'],
            'status' => 1,
        ],true);

        // store per area location
        foreach ($dto['area_locations'] as $area_location){
            foreach ($area_location['area_security'] as $item) {
                app('CreatePatrolScheduleAreaService')->execute([
                    'patrol_schedule_uuid' => $schedule['data']->uuid,
                    'area_uuid' => $item['area_uuid'],
                    'area_location_uuid' => $area_location['uuid'],
                    'securities' => $item['securities']
                ], true);
            }
        }

        $this->results['data'] = $schedule['data'];
        $this->results['message'] = "Patrol Schedule successfully created";
    }

    public function prepare ($dto) {
        $dto['patrol_no'] = Generate::generateOrderNumber(PatrolSchedule::count()+1,7);
        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_uuid' => ['required', 'uuid', new ExistsUuid(new Site())],
            'manager_uuid' => ['required' , 'uuid', new ExistsUuid(new User())],
            'patrol_title_uuid' => ['required' , 'uuid', new ExistsUuid(new PatrolTitle())],
            'patrol_type_uuid' => ['required' , 'uuid', new ExistsUuid(new PatrolType())],
            'datetime' => ['required', 'integer']
        ];
    }

}
