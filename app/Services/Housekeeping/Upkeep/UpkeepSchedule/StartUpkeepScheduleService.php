<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Exceptions\CustomException;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class StartUpkeepScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        // update upkeep schedule and upkeep area status
        $upkeep_schedule = app('UpdateUpkeepScheduleService')->execute([
            'upkeep_schedule_id' => $dto['upkeep_schedule']->id,
            'status' => 2,
            'is_pending' => false,
            'start_datetime' => $dto['upkeep_schedule']->start_datetime == null ? Carbon::now()->timestamp : $dto['upkeep_schedule']->start_datetime,
            'version' => $dto['version']
        ], true);

        foreach ($dto['upkeep_schedule']->upkeepScheduleAreas as $upkeep_area){
            app('UpdateUpkeepScheduleAreaService')->execute([
                'upkeep_schedule_area_id' => $upkeep_area->id,
                'housekeeping_uuid' => $dto['housekeeping_uuid'],
                'start_at' => $upkeep_area->start_at == null ? Carbon::now()->timestamp : $upkeep_area->start_at,
                'status' => in_array($upkeep_area->status, [1,3,4]) ? 2 : $upkeep_area->status,
                'version' => $upkeep_area->version
            ], true);
        }

        foreach ($dto['upkeep_schedule_areas'] as $item) {
            foreach ($item->housekeepingOnAreaUpkeep as $housekeeping){
                // notif
                $sec = $dto['housekeeping'];
                $site_name = $upkeep_schedule['data']->site->name;
                $area_location_name = $item->areaLocation->name;

                BroadcastFCMNotification::dispatch([
                    "topic" => $housekeeping->housekeeping->uuid,
                    "data" => [
                        "title" => "Perawatan Telah Dimulai",
                        'body' => "Security $sec->name telah memulai housekeeping terjadwal untuk Aset $area_location_name di $site_name"
                    ],
                    "other_config" => [
                        "user_id" => $housekeeping->housekeeping->id,
                        "source_id" => $upkeep_schedule['data']->upkeep_type_id,
                        "data" => json_encode([
                            'upkeep_schedule_uuid' => $dto['upkeep_schedule_uuid']
                        ]),
                        "notification_type_id" => 3,
                        "title" => "Perawatan Telah Dimulai",
                        'text' => "Security $sec->name telah memulai housekeeping terjadwal untuk Aset $area_location_name di $site_name"
                    ]
                ]);
            }
        }


        $this->results['data'] = $upkeep_schedule['data'];
        $this->results['message'] = "Recurring Upkeep Schedule successfully started";
    }

    public function prepare ($dto) 
    {
        $dto['upkeep_schedule'] = UpkeepSchedule::find($this->findIdByUuid(UpkeepSchedule::query(), $dto['upkeep_schedule_uuid']));
        $dto['upkeep_schedule_areas'] = $dto['upkeep_schedule']->upkeepScheduleAreas;
        $dto['housekeeping'] = User::find($this->findIdByUuid(User::query(), $dto['housekeeping_uuid']));

        if (!in_array($dto['upkeep_schedule']->status, [1,4]))
        throw new CustomException('Current Upkeep Schedule Status invalid', 400);

        if ($dto['housekeeping']->userRole->role_id !== 8)
        throw new CustomException('User is not housekeeping', 400);

        if (!in_array($dto['upkeep_schedule']->site_id, $dto['housekeeping']->arrayOfSiteAccess()))
        throw new CustomException('Housekeeping is not in charge of this site', 400);

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        return $dto;
    }

    public function rules ($dto) {
        return [
            'upkeep_schedule_uuid' => ['required','uuid', new ExistsUuid(new UpkeepSchedule())],
            'housekeeping_uuid' => ['required','uuid', new ExistsUuid(new User())],
        ];
    }

}
