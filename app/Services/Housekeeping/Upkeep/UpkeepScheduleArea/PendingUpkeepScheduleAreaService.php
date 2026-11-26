<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepScheduleArea;

use App\Exceptions\CustomException;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PendingUpkeepScheduleAreaService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $upkeep_schedule_area = app('UpdateUpkeepScheduleAreaService')->execute([
            'upkeep_schedule_area_id' => $dto['upkeep_schedule_area']->id,
            'status' => 4,
            'pending_remark' => $dto['pending_remark'],
            'version' => $dto['version']
        ], true);

        $upkeep_schedule = app('UpdateUpkeepScheduleService')->execute([
            'upkeep_schedule_id' => $dto['upkeep_schedule']->id,
            'status' => 4,
            'is_pending' => true,
            'version' => $dto['upkeep_schedule']->version
        ], true);

        $notif_obj = [
            'title' => "Upkeep Report Pending",
            'body' => 'ditunda',
            'is_pending' => true
        ];

        // notif
        $user = Auth::user()->name;
        $site_name = $dto['upkeep_schedule']->site->name;
        $area_location_name = $dto['upkeep_schedule']->upkeepScheduleAreas[0]->areaLocation->name;
        $upkeep_type = $dto['upkeep_schedule']->upkeep_type_id == 1 ? 'terjadwal' : 'komplain';

        foreach ($dto['upkeep_schedule']->upkeepScheduleAreas as $item) {
            foreach ($item->housekeepingOnAreaUpkeep as $housekeeping) {
                BroadcastFCMNotification::dispatch([
                    "topic" => $housekeeping->housekeeping->uuid,
                    "data" => [
                        "title" => $notif_obj['title'],
                        "body" => "Report Perawatan Housekeeping $upkeep_type ".$notif_obj['body']." oleh $user untuk lokasi $area_location_name di $site_name"
                    ],
                    "other_config" => [
                        "user_id" => $housekeeping->upkeepScheduleArea->housekeeping_id,
                        "source_id" => $dto['upkeep_schedule']->upkeep_type_id,
                        "notification_type_id" => $dto['upkeep_schedule']->upkeep_type_id,
                        "is_pending" => $notif_obj['is_pending'],
                        "data" => json_encode([
                            'upkeep_schedule_uuid' => $dto['upkeep_schedule']->uuid
                        ]),
                        "title" => $notif_obj['title'],
                        'text' => "Report Perawatan Housekeeping $upkeep_type ".$notif_obj['body']." oleh $user untuk lokasi $area_location_name di $site_name"
                    ]
                ]);
            }
        }

        foreach ($dto['upkeep_schedule']->manager->siteManagerHousekeepings() as $row) {
            BroadcastFCMNotification::dispatch([
                "topic" => $row->manager->uuid,
                "data" => [
                    "title" => $notif_obj['title'],
                    "body" => "Report Perawatan Housekeeping $upkeep_type ".$notif_obj['body']." oleh $user untuk lokasi $area_location_name di $site_name"
                ],
                "other_config" => [
                    "user_id" => $row->manager_id,
                    "source_id" => $dto['upkeep_schedule']->upkeep_type_id,
                    "notification_type_id" => $dto['upkeep_schedule']->upkeep_type_id,
                    "is_pending" => $notif_obj['is_pending'],
                    "data" => json_encode([
                        'upkeep_schedule_uuid' => $dto['upkeep_schedule']->uuid
                    ]),
                    "title" => $notif_obj['title'],
                    'text' => "Report Perawatan Housekeeping $upkeep_type ".$notif_obj['body']." oleh $user untuk lokasi $area_location_name di $site_name"
                ]
            ]);
        }

        $this->results['data'] = $upkeep_schedule['data'];
        $this->results['message'] = "Upkeep Schedule pending success";
    }

    public function prepare ($dto) 
    {
        $dto['upkeep_schedule_area'] = UpkeepScheduleArea::find($this->findIdByUuid(UpkeepScheduleArea::query(), $dto['upkeep_schedule_area_uuid']));
        $dto['upkeep_schedule'] = UpkeepSchedule::find($dto['upkeep_schedule_area']->upkeep_schedule_id);
        $dto['housekeeping'] = User::find($this->findIdByUuid(User::query(), $dto['housekeeping_uuid']));

        if ($dto['housekeeping']->id !== $dto['upkeep_schedule_area']->housekeeping_id)
        throw new CustomException('Housekeeping is not in charge of this upkeep schedule', 400);

        if ($dto['upkeep_schedule']->status !== 2)
        throw new CustomException('Current Upkeep Schedule Status invalid', 400);

        if ($dto['upkeep_schedule_area']->status !== 2)
        throw new CustomException('Current Upkeep Schedule Area Status invalid', 400);

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        return $dto;
    }

    public function rules ($dto) {
        return [
            'upkeep_schedule_area_uuid' => ['required','uuid', new ExistsUuid(new UpkeepScheduleArea())],
            'housekeeping_uuid' => ['required','uuid', new ExistsUuid(new User())],
        ];
    }

}
