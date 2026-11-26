<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Exceptions\CustomException;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Jobs\SendWA;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class RequestApprovalUpkeepScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        // update upkeep schedule and upkeep area status
        $upkeep_schedule = app('UpdateUpkeepScheduleService')->execute([
            'upkeep_schedule_id' => $dto['upkeep_schedule']->id,
            'status' => 3,
            'version' => $dto['version']
        ], true);

        // notif ke manager
        $manager = $upkeep_schedule['data']->manager;
        $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
            'user_uuid' => $manager->uuid,
            'site_uuid' => $upkeep_schedule['data']->site->uuid
        ])['data'];

        if ($manager != null and $can_receive_notification) {
            $sec = $dto['housekeeping'];
            $site_name = $upkeep_schedule['data']->site->name;
            $area_location_name = $upkeep_schedule['data']->upkeepScheduleAreas[0]->areaLocation->name;
            $upkeep_type = $upkeep_schedule['data']->upkeep_type_id == 1 ? 'terjadwal' : 'komplain';
            $type_message = $upkeep_schedule['data']->upkeep_type_id == 1 ? "Jadwal Perawatan Housekeeping" : "Komplain";

            SendWA::dispatch([
                'phone_number' => $manager->phone_number,
                'message' => "$type_message Selesai," . $site_name. " - " . $area_location_name . ", " . carbon_parse((int) $upkeep_schedule['data']->datetime)->addHours(7)->format('d/m/Y H:i:s') . " \n".
                "Periksa hasil Pekerjaan."
            ]);

            BroadcastFCMNotification::dispatch([
                "topic" => $upkeep_schedule['data']->manager->uuid,
                "data" => [
                    "title" => "Approval Request Perawatan Housekeeping",
                    "body" => "Approval Request Perawatan Housekeeping $upkeep_type oleh $sec->name untuk lokasi $area_location_name di $site_name"
                ],
                "other_config" => [
                    "user_id" => $upkeep_schedule['data']->manager_id,
                    "source_id" => $upkeep_schedule['data']->upkeep_type_id,
                    "notification_type_id" => $upkeep_schedule['data']->upkeep_type_id,
                    "is_pending" => false,
                    "data" => json_encode([
                        'upkeep_schedule_uuid' => $dto['upkeep_schedule_uuid']
                    ]),
                    "title" => "Approval Request Perawatan Housekeeping",
                    'text' => "Approval Request Perawatan Housekeeping $upkeep_type oleh $sec->name untuk lokasi $area_location_name di $site_name"
                ]
            ]);
        }

        $this->results['data'] = $upkeep_schedule['data'];
        $this->results['message'] = "Upkeep Schedule approval successfully requested";
    }

    public function prepare ($dto) 
    {
        $dto['upkeep_schedule'] = UpkeepSchedule::find($this->findIdByUuid(UpkeepSchedule::query(), $dto['upkeep_schedule_uuid']));
        $dto['housekeeping'] = User::find($this->findIdByUuid(User::query(), $dto['housekeeping_uuid']));

        if ($dto['upkeep_schedule']->status !== 2)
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
