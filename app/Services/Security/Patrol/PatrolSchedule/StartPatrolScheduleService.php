<?php
namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Exceptions\CustomException;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class StartPatrolScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        // update patrol schedule and patrol area status
        $patrol_schedule = app('UpdatePatrolScheduleService')->execute([
            'patrol_schedule_id' => $dto['patrol_schedule']->id,
            'status' => 2,
            'start_datetime' => $dto['patrol_schedule']->start_datetime == null ? Carbon::now()->timestamp : $dto['patrol_schedule']->start_datetime,
            'is_pending' => false,
            'version' => $dto['version']
        ], true);

        foreach ($dto['patrol_schedule']->patrolScheduleAreas as $patrol_area){
            app('UpdatePatrolScheduleAreaService')->execute([
                'patrol_schedule_area_id' => $patrol_area->id,
                'security_uuid' => $dto['security_uuid'],
                'start_at' => $patrol_area->start_at == null ? Carbon::now()->timestamp : $patrol_area->start_at,
                'status' => 2,
                'version' => $patrol_area->version
            ], true);
        }

        foreach ($dto['patrol_schedule_areas'] as $item) {
            foreach ($item->securityOnAreaPatrol as $security){
                // notif
                $sec = $dto['security'];
                $site_name = $patrol_schedule['data']->site->name;
                $area_location_name = $item->areaLocation->name;

                BroadcastFCMNotification::dispatch([
                    "topic" => $security->security->uuid,
                    "data" => [
                        "title" => "Patroli Telah Dimulai",
                        'body' => "Security $sec->name telah memulai patroli terjadwal untuk Aset $area_location_name di $site_name"
                    ],
                    "other_config" => [
                        "user_id" => $security->security->id,
                        "source_id" => $patrol_schedule['data']->patrol_type_id,
                        "data" => json_encode([
                            'patrol_schedule_uuid' => $dto['patrol_schedule_uuid']
                        ]),
                        "notification_type_id" => 3,
                        "title" => "Patroli Telah Dimulai",
                        'text' => "Security $sec->name telah memulai patroli terjadwal untuk Aset $area_location_name di $site_name"
                    ]
                ]);
            }  
        }
        
        

        $this->results['data'] = $patrol_schedule['data'];
        $this->results['message'] = "Recurring Patrol Schedule successfully started";
    }

    public function prepare ($dto) 
    {
        $dto['patrol_schedule'] = PatrolSchedule::find($this->findIdByUuid(PatrolSchedule::query(), $dto['patrol_schedule_uuid']));
        $dto['patrol_schedule_areas'] = $dto['patrol_schedule']->patrolScheduleAreas;
        $dto['security'] = User::find($this->findIdByUuid(User::query(), $dto['security_uuid']));

        if (!in_array($dto['patrol_schedule']->status, [1,4]))
        throw new CustomException('Current Patrol Schedule Status invalid', 400);

        if ($dto['security']->userRole->role_id !== 7)
        throw new CustomException('User is not security', 400);

        if (!in_array($dto['patrol_schedule']->site_id, $dto['security']->arrayOfSiteAccess()))
        throw new CustomException('Security is not in charge of this site', 400);

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        return $dto;
    }

    public function rules ($dto) {
        return [
            'patrol_schedule_uuid' => ['required','uuid', new ExistsUuid(new PatrolSchedule())],
            'security_uuid' => ['required','uuid', new ExistsUuid(new User())],
        ];
    }

}
