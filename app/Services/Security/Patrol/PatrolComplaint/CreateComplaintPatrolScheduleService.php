<?php
namespace App\Services\Security\Patrol\PatrolComplaint;

use App\Helpers\Generate;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Models\Security\MasterData\Area as SecurityArea;
use App\Models\Security\MasterData\AreaLocation as SecurityAreaLocation;
use App\Models\Security\Patrol\PatrolRecurrenceType;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\PatrolType;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class CreateComplaintPatrolScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        // return $this->results['data'] = $dto;
        
        $patrol_no = Generate::generateOrderNumber(PatrolSchedule::count()+1,7);
        $schedule = app('StorePatrolScheduleService')->execute([
            'site_uuid' => $dto['site_uuid'],
            'manager_uuid' => $dto['manager_uuid'],
            'patrol_type_uuid' => $dto['patrol_type']->uuid,
            'patrol_no' => $patrol_no,
            'datetime' => (int) $dto['datetime'],
            'status' => 1,
        ],true);

        // store per area location
        $securities = [];
        foreach ($dto['area_locations'] as $area_location){
            foreach ($area_location['area_security'] as $item) {
                $patrol_schedule_area = app('CreatePatrolScheduleAreaService')->execute([
                    'patrol_schedule_uuid' => $schedule['data']->uuid,
                    'area_uuid' => $item['area_uuid'],
                    'area_location_uuid' => $area_location['uuid'],
                    'securities' => $item['securities']
                ], true);

                // create complaint information and complaint photo
                app('CreateComplaintPatrolInformationService')->execute([
                    'patrol_schedule_area_uuid' => $patrol_schedule_area['data']->uuid,
                    'problem_note' => $item['problem_note'],
                    'other_information' => $item['other_information'] ?? null,
                    'photo' => $item['photo'] ?? null
                ], true);
                array_push($securities, explode(',',$item['securities']));
            }
        }

        $notif = false;
        if ($dto['datetime'] - $dto['datetime_start_today'] < 86400) {
            $notif = true;

            $site_name = $schedule['data']->site->name;
            $area_location_name = $schedule['data']->patrolScheduleAreas[0]->areaLocation->name;
            $time = Carbon::parse($schedule['data']->datetime)->addHours(7)->format('d/m/Y H:i');
        }

        // insert securities into security patrol schedule
        $securities = collect($securities)->flatten()->unique()->values()->toArray();
        foreach ($securities as $item){
            app('AddSecurityPatrolScheduleService')->execute([
                'security_uuid' => $item,
                'patrol_schedule_uuid' => $schedule['data']->uuid
            ], true);

            // notif ke security
            if ($notif) {
                BroadcastFCMNotification::dispatch([
                    "topic" => $item,
                    "data" => [
                        "title" => "Komplain Patroli Baru",
                        "body" => "$time untuk Komplain Patroli Area Location $area_location_name di $site_name"
                    ],
                    "other_config" => [
                        "user_id" => $dto['manager_id'],
                        "source_id" => $dto['patrol_type']->id,
                        "data" => json_encode([
                            'patrol_schedule_uuid' => $schedule['data']->uuid
                        ]),
                        "notification_type_id" => $dto['patrol_type']->id,
                        "title" => "Komplain Patroli Baru",
                        "text" => "$time untuk Komplain Patroli Area Location $area_location_name di $site_name"
                    ]
                ]);
            }
        }

        // notif ke manager
        if ($notif) {
            BroadcastFCMNotification::dispatch([
                "topic" => $this->findUuidByUid(User::query(), $dto['manager_id']),
                "data" => [
                    "title" => "Komplain Patroli Baru",
                    "body" => "$time untuk Komplain Patroli Area Location $area_location_name di $site_name"
                ],
                "other_config" => [
                    "user_id" => $dto['manager_id'],
                    "source_id" => $dto['patrol_type']->id,
                    "data" => json_encode([
                        'patrol_schedule_uuid' => $schedule['data']->uuid
                    ]),
                    "notification_type_id" => $dto['patrol_type']->id,
                    "title" => "Komplain Patroli Baru",
                    "text" => "$time untuk Komplain Patroli Area Location $area_location_name di $site_name"
                ]
            ]);
        }

        $this->results['data'] = $schedule['data'];
        $this->results['message'] = "Complaint Patrol Schedule successfully created";
    }

    public function prepare ($dto) {
        if (isset($dto['manager_uuid'])){
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        $dto['patrol_type'] = PatrolType::where('id', 2)->first();

        return $dto;
    }

    public function rules ($dto) {
        return [
            'manager_uuid' => ['required','uuid', new ExistsUuid(new User())],
            'datetime' => ['required','numeric'],
            'description' => ['nullable','string'],
            'area_locations' => ['required', 'array'],
            'area_locations.*.uuid' => ['required', 'uuid', new ExistsUuid(new SecurityAreaLocation())],
            'area_locations.*.area_security' => ['required', 'array'],
            'area_locations.*.area_security.*.area_uuid' => ['required', 'uuid', new ExistsUuid(new SecurityArea())],
        ];
    }

}
