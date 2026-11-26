<?php
namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Helpers\Generate;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Models\Security\Patrol\PatrolRecurrenceType;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\PatrolType;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class CreateRecurringPatrolScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $title = app('StorePatrolTitleService')->execute([
            'site_uuid' => $dto['site_uuid'],
            'patrol_recurrence_type_uuid' => isset($dto['patrol_recurrence_type_uuid']) ? $dto['patrol_recurrence_type_uuid'] : null,
            'manager_id' => $dto['manager_id'],
            'title' => $dto['title'],
            'description' => $dto['description'] ?? null,
            'start_date' => $dto['start_date'],
            'end_date' => $dto['end_date'],
            'time' => $dto['time'],
            'weekly_recurrence_type' => $dto['weekly_recurrence_type'] ?? null,
        ], true);

        foreach ($dto['datetimes'] as $datetime){
            $patrol_no = Generate::generateOrderNumber(PatrolSchedule::count()+1,7);
            $schedule = app('StorePatrolScheduleService')->execute([
                'site_uuid' => $dto['site_uuid'],
                'manager_uuid' => $dto['manager_uuid'],
                'patrol_title_uuid' => $title['data']->uuid,
                'patrol_type_uuid' => $dto['patrol_type']->uuid,
                'patrol_no' => $patrol_no,
                'datetime' => (int) $datetime,
                'status' => 1,
            ],true);

            // store per area location
            $securities = [];
            foreach ($dto['area_locations'] as $area_location){
                foreach ($area_location['area_security'] as $item) {
                    $test = app('CreatePatrolScheduleAreaService')->execute([
                        'patrol_schedule_uuid' => $schedule['data']->uuid,
                        'area_uuid' => $item['area_uuid'],
                        'area_location_uuid' => $area_location['uuid'],
                        'securities' => $item['securities']
                    ], true);
                    array_push($securities, explode(',',$item['securities']));
                }
            }

            $notif = false;
            if ($datetime - $dto['datetime_start_today'] < 86400) {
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
                            "title" => "Jadwal Patroli Baru",
                            "body" => "$time untuk Patroli di lokasi $area_location_name di site $site_name"
                        ],
                        "other_config" => [
                            "user_id" => $dto['manager_id'],
                            "source_id" => $dto['patrol_type']->id,
                            "data" => json_encode([
                                'patrol_schedule_uuid' => $schedule['data']->uuid
                            ]),
                            "notification_type_id" => $dto['patrol_type']->id,
                            "title" => "Jadwal Patroli Baru",
                            "text" => "$time untuk Patroli di lokasi $area_location_name di site $site_name"
                        ]
                    ]);
                }
            }

            // notif ke manager
            if ($notif) {
                BroadcastFCMNotification::dispatch([
                    "topic" => $this->findUuidByUid(User::query(), $dto['manager_id']),
                    "data" => [
                        "title" => "Jadwal Patroli Baru",
                        "body" => "$time untuk Patroli di lokasi $area_location_name di site $site_name"
                    ],
                    "other_config" => [
                        "user_id" => $dto['manager_id'],
                        "source_id" => $dto['patrol_type']->id,
                        "data" => json_encode([
                            'patrol_schedule_uuid' => $schedule['data']->uuid
                        ]),
                        "notification_type_id" => $dto['patrol_type']->id,
                        "title" => "Jadwal Patroli Baru",
                        "text" => "$time untuk Patroli di lokasi $area_location_name di site $site_name"
                    ]
                ]);
            }
            

        }

        $this->results['data'] = $title['data'];
        $this->results['message'] = "Recurring Patrol Schedule successfully created";
    }

    public function prepare ($dto) {
        if (isset($dto['manager_uuid'])){
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        if (isset($dto['patrol_recurrence_type_uuid'])){
            $dto['patrol_recurrence_type_id'] = $this->findIdByUuid(PatrolRecurrenceType::query(), $dto['patrol_recurrence_type_uuid']);
        }

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        $dto['patrol_type'] = PatrolType::where('id', 1)->first();

        return $dto;
    }

    public function rules ($dto) {
        return [
            'manager_uuid' => ['required','uuid', new ExistsUuid(new User())],
            'patrol_recurrence_type_uuid' => ['required','uuid', new ExistsUuid(new PatrolRecurrenceType())],
            'weekly_recurrence_type' => ['nullable', 'string'],
            'title' => ['required', 'string'],  
            'start_date' => ['required','date'],
            'end_date' => ['required','date'],
            'time' => ['required'],
            'datetimes' => ['required','array'],
            'datetimes.*' => ['required','numeric'],
            'description' => ['nullable','string'],
        ];
    }

    public function messages ($dtos) {
        return [];
    }

}
