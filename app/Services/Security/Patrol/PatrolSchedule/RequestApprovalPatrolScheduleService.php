<?php
namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Exceptions\CustomException;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Jobs\SendWA;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class RequestApprovalPatrolScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        // update patrol schedule and patrol area status
        $patrol_schedule = app('UpdatePatrolScheduleService')->execute([
            'patrol_schedule_id' => $dto['patrol_schedule']->id,
            'status' => 3,
            'version' => $dto['version']
        ], true);

        // notif ke manager
        $manager = $patrol_schedule['data']->manager;
        $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
            'user_uuid' => $manager->uuid,
            'site_uuid' => $patrol_schedule['data']->site->uuid
        ])['data'];

        if ($manager != null and $can_receive_notification) {
            $sec = $dto['security'];
            $site_name = $patrol_schedule['data']->site->name;
            $area_location_name = $patrol_schedule['data']->patrolScheduleAreas[0]->areaLocation->name;
            $patrol_type = $patrol_schedule['data']->patrol_type_id == 1 ? 'terjadwal' : 'komplain';
            $type_message = $patrol_schedule['data']->patrol_type_id == 1 ? "Jadwal Patroli" : "Komplain";

            SendWA::dispatch([
                'phone_number' => $manager->phone_number,
                'message' => "$type_message Selesai," . $site_name. " - " . $area_location_name . ", " . carbon_parse((int) $patrol_schedule['data']->datetime)->addHours(7)->format('d/m/Y H:i:s') . " \n".
                "Periksa hasil Pekerjaan."
            ]);

            BroadcastFCMNotification::dispatch([
                "topic" => $patrol_schedule['data']->manager->uuid,
                "data" => [
                    "title" => "Approval Request Patroli",
                    "body" => "Approval Request Patroli $patrol_type oleh $sec->name untuk lokasi $area_location_name di $site_name"
                ],
                "other_config" => [
                    "user_id" => $patrol_schedule['data']->manager_id,
                    "source_id" => $patrol_schedule['data']->patrol_type_id,
                    "notification_type_id" => $patrol_schedule['data']->patrol_type_id,
                    "is_pending" => false,
                    "data" => json_encode([
                        'patrol_schedule_uuid' => $dto['patrol_schedule_uuid']
                    ]),
                    "title" => "Approval Request Patroli",
                    'text' => "Approval Request Patroli $patrol_type oleh $sec->name untuk lokasi $area_location_name di $site_name"
                ]
            ]);
        }

        $this->results['data'] = $patrol_schedule['data'];
        $this->results['message'] = "Patrol Schedule approval successfully requested";
    }

    public function prepare ($dto) 
    {
        $dto['patrol_schedule'] = PatrolSchedule::find($this->findIdByUuid(PatrolSchedule::query(), $dto['patrol_schedule_uuid']));
        $dto['security'] = User::find($this->findIdByUuid(User::query(), $dto['security_uuid']));

        if ($dto['patrol_schedule']->status !== 2)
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
