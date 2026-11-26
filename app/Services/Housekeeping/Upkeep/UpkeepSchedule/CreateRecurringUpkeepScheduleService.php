<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Helpers\Generate;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Models\Housekeeping\Upkeep\UpkeepRecurrenceType;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\UpkeepType;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class CreateRecurringUpkeepScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $title = app('StoreUpkeepTitleService')->execute([
            'site_uuid' => $dto['site_uuid'],
            'upkeep_recurrence_type_uuid' => isset($dto['upkeep_recurrence_type_uuid']) ? $dto['upkeep_recurrence_type_uuid'] : null,
            'manager_id' => $dto['manager_id'],
            'title' => $dto['title'],
            'description' => $dto['description'] ?? null,
            'start_date' => $dto['start_date'],
            'end_date' => $dto['end_date'],
            'time' => $dto['time'],
            'weekly_recurrence_type' => $dto['weekly_recurrence_type'] ?? null,
        ], true);

        foreach ($dto['datetimes'] as $datetime){
            $upkeep_no = Generate::generateOrderNumber(UpkeepSchedule::count()+1,7);
            $schedule = app('StoreUpkeepScheduleService')->execute([
                'site_uuid' => $dto['site_uuid'],
                'manager_uuid' => $dto['manager_uuid'],
                'upkeep_title_uuid' => $title['data']->uuid,
                'upkeep_type_uuid' => $dto['upkeep_type']->uuid,
                'upkeep_no' => $upkeep_no,
                'datetime' => (int) $datetime,
                'status' => 1,
            ],true);

            // store per area location
            $housekeepings = [];
            foreach ($dto['area_locations'] as $area_location){
                foreach ($area_location['area_housekeeping'] as $item) {
                    $test = app('CreateUpkeepScheduleAreaService')->execute([
                        'upkeep_schedule_uuid' => $schedule['data']->uuid,
                        'area_uuid' => $item['area_uuid'],
                        'area_location_uuid' => $area_location['uuid'],
                        'housekeepings' => $item['housekeepings']
                    ], true);
                    array_push($housekeepings, explode(',',$item['housekeepings']));
                }
            }

            $notif = false;
            if ($datetime - $dto['datetime_start_today'] < 86400) {
                $notif = true;

                $site_name = $schedule['data']->site->name;
                $area_location_name = $schedule['data']->upkeepScheduleAreas[0]->areaLocation->name;
                $time = Carbon::parse($schedule['data']->datetime)->addHours(7)->format('d/m/Y H:i');
            }

            // insert housekeepings into housekeeping upkeep schedule
            $housekeepings = collect($housekeepings)->flatten()->unique()->values()->toArray();
            foreach ($housekeepings as $item){
                app('AddHousekeepingUpkeepScheduleService')->execute([
                    'housekeeping_uuid' => $item,
                    'upkeep_schedule_uuid' => $schedule['data']->uuid
                ], true);

                // notif ke security
                if ($notif) {
                    BroadcastFCMNotification::dispatch([
                        "topic" => $item,
                        "data" => [
                            "title" => "Jadwal Perawatan Baru",
                            "body" => "$time untuk Perawatan di lokasi $area_location_name di site $site_name"
                        ],
                        "other_config" => [
                            "user_id" => $dto['manager_id'],
                            "source_id" => $dto['upkeep_type']->id,
                            "data" => json_encode([
                                'upkeep_schedule_uuid' => $schedule['data']->uuid
                            ]),
                            "notification_type_id" => $dto['upkeep_type']->id,
                            "title" => "Jadwal Perawatan Baru",
                            "text" => "$time untuk Perawatan di lokasi $area_location_name di site $site_name"
                        ]
                    ]);
                }
            }

            // notif ke manager
            if ($notif) {
                BroadcastFCMNotification::dispatch([
                    "topic" => $this->findUuidByUid(User::query(), $dto['manager_id']),
                    "data" => [
                        "title" => "Jadwal Perawatan Baru",
                        "body" => "$time untuk Perawatan di lokasi $area_location_name di site $site_name"
                    ],
                    "other_config" => [
                        "user_id" => $dto['manager_id'],
                        "source_id" => $dto['upkeep_type']->id,
                        "data" => json_encode([
                            'upkeep_schedule_uuid' => $schedule['data']->uuid
                        ]),
                        "notification_type_id" => $dto['upkeep_type']->id,
                        "title" => "Jadwal Perawatan Baru",
                        "text" => "$time untuk Perawatan di lokasi $area_location_name di site $site_name"
                    ]
                ]);
            }

        }

        $this->results['data'] = $title['data'];
        $this->results['message'] = "Recurring Upkeep Schedule successfully created";
    }

    public function prepare ($dto) {
        if (isset($dto['manager_uuid'])){
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        if (isset($dto['upkeep_recurrence_type_uuid'])){
            $dto['upkeep_recurrence_type_id'] = $this->findIdByUuid(UpkeepRecurrenceType::query(), $dto['upkeep_recurrence_type_uuid']);
        }

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        $dto['upkeep_type'] = UpkeepType::where('id', 1)->first();

        return $dto;
    }

    public function rules ($dto) {
        return [
            'manager_uuid' => ['required','uuid', new ExistsUuid(new User())],
            'upkeep_recurrence_type_uuid' => ['required','uuid', new ExistsUuid(new UpkeepRecurrenceType())],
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
