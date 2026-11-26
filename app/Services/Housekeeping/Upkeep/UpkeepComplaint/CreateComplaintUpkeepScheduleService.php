<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepComplaint;

use App\Helpers\Generate;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Models\Housekeeping\MasterData\Area as HousekeepingArea;
use App\Models\Housekeeping\MasterData\AreaLocation as HousekeepingAreaLocation;
use App\Models\Housekeeping\Upkeep\UpkeepRecurrenceType;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\UpkeepType;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class CreateComplaintUpkeepScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        
        $upkeep_no = Generate::generateOrderNumber(UpkeepSchedule::count()+1,7);
        $schedule = app('StoreUpkeepScheduleService')->execute([
            'site_uuid' => $dto['site_uuid'],
            'manager_uuid' => $dto['manager_uuid'],
            'upkeep_type_uuid' => $dto['upkeep_type']->uuid,
            'upkeep_no' => $upkeep_no,
            'datetime' => (int) $dto['datetime'],
            'status' => 1,
        ],true);

        // store per area location
        $housekeepings = [];
        foreach ($dto['area_locations'] as $area_location){
            foreach ($area_location['area_housekeeping'] as $item) {
                $upkeep_schedule_area = app('CreateUpkeepScheduleAreaService')->execute([
                    'upkeep_schedule_uuid' => $schedule['data']->uuid,
                    'area_uuid' => $item['area_uuid'],
                    'area_location_uuid' => $area_location['uuid'],
                    'housekeepings' => $item['housekeepings']
                ], true);

                // create complaint information and complaint photo
                app('CreateComplaintUpkeepInformationService')->execute([
                    'upkeep_schedule_area_uuid' => $upkeep_schedule_area['data']->uuid,
                    'problem_note' => $item['problem_note'],
                    'other_information' => $item['other_information'] ?? null,
                    'photo' => $item['photo'] ?? null
                ], true);
                array_push($housekeepings, explode(',',$item['housekeepings']));
            }
        }

        $notif = false;
        if ($dto['datetime'] - $dto['datetime_start_today'] < 86400) {
            $notif = true;

            $site_name = $schedule['data']->site->name;
            $area_location_name = $schedule['data']->upkeepScheduleAreas[0]->areaLocation->name;
            $time = Carbon::parse($schedule['data']->datetime)->addHours(7)->format('d/m/Y H:i');
        }

        // insert securities into housekeeping upkeep schedule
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
                        "title" => "Jadwal Komplain Perawatan Baru",
                        "body" => "$time untuk Komplain Perawatan di lokasi $area_location_name di site $site_name"
                    ],
                    "other_config" => [
                        "user_id" => $dto['manager_id'],
                        "source_id" => $dto['upkeep_type']->id,
                        "data" => json_encode([
                            'upkeep_schedule_uuid' => $schedule['data']->uuid
                        ]),
                        "notification_type_id" => $dto['upkeep_type']->id,
                        "title" => "Jadwal Komplain Perawatan Baru",
                        "text" => "$time untuk Komplain Perawatan di lokasi $area_location_name di site $site_name"
                    ]
                ]);
            }
        }

        // notif ke manager
        if ($notif) {
            BroadcastFCMNotification::dispatch([
                "topic" => $this->findUuidByUid(User::query(), $dto['manager_id']),
                "data" => [
                    "title" => "Jadwal Komplain Perawatan Baru",
                    "body" => "$time untuk Komplain Perawatan di lokasi $area_location_name di site $site_name"
                ],
                "other_config" => [
                    "user_id" => $dto['manager_id'],
                    "source_id" => $dto['upkeep_type']->id,
                    "data" => json_encode([
                        'upkeep_schedule_uuid' => $schedule['data']->uuid
                    ]),
                    "notification_type_id" => $dto['upkeep_type']->id,
                    "title" => "Jadwal Komplain Perawatan Baru",
                    "text" => "$time untuk Komplain Perawatan di lokasi $area_location_name di site $site_name"
                ]
            ]);
        }

        $this->results['data'] = $schedule['data'];
        $this->results['message'] = "Complaint Upkeep Schedule successfully created";
    }

    public function prepare ($dto) {
        if (isset($dto['manager_uuid'])){
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        $dto['upkeep_type'] = UpkeepType::where('id', 2)->first();

        return $dto;
    }

    public function rules ($dto) {
        return [
            'manager_uuid' => ['required','uuid', new ExistsUuid(new User())],
            'datetime' => ['required','numeric'],
            'description' => ['nullable','string'],
            'area_locations' => ['required', 'array'],
            'area_locations.*.uuid' => ['required', 'uuid', new ExistsUuid(new HousekeepingAreaLocation())],
            'area_locations.*.area_housekeeping' => ['required', 'array'],
            'area_locations.*.area_housekeeping.*.area_uuid' => ['required', 'uuid', new ExistsUuid(new HousekeepingArea())],
        ];
    }

}
