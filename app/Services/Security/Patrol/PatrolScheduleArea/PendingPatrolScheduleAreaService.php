<?php
namespace App\Services\Security\Patrol\PatrolScheduleArea;

use App\Exceptions\CustomException;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PendingPatrolScheduleAreaService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $patrol_schedule_area = app('UpdatePatrolScheduleAreaService')->execute([
            'patrol_schedule_area_id' => $dto['patrol_schedule_area']->id,
            'status' => 4,
            'pending_remark' => $dto['pending_remark'],
            'version' => $dto['version']
        ], true);

        $patrol_schedule = app('UpdatePatrolScheduleService')->execute([
            'patrol_schedule_id' => $dto['patrol_schedule']->id,
            'status' => 4,
            'is_pending' => true,
            'version' => $dto['patrol_schedule']->version
        ], true);

        $notif_obj = [
            'title' => "Patrol Report Pending",
            'body' => 'ditunda',
            'is_pending' => true
        ];

        // notif
        $user = Auth::user()->name;
        $site_name = $dto['patrol_schedule']->site->name;
        $area_location_name = $dto['patrol_schedule']->patrolScheduleAreas[0]->areaLocation->name;
        $patrol_type = $dto['patrol_schedule']->patrol_type_id == 1 ? 'terjadwal' : 'komplain';

        foreach ($dto['patrol_schedule']->patrolScheduleAreas as $item) {
            foreach ($item->securityOnAreaPatrol as $security) {
                BroadcastFCMNotification::dispatch([
                    "topic" => $security->security->uuid,
                    "data" => [
                        "title" => $notif_obj['title'],
                        "body" => "Report Patroli $patrol_type ".$notif_obj['body']." oleh $user untuk lokasi $area_location_name di $site_name"
                    ],
                    "other_config" => [
                        "user_id" => $security->patrolScheduleArea->security_id,
                        "source_id" => $dto['patrol_schedule']->patrol_type_id,
                        "notification_type_id" => $dto['patrol_schedule']->patrol_type_id,
                        "is_pending" => $notif_obj['is_pending'],
                        "data" => json_encode([
                            'patrol_schedule_uuid' => $dto['patrol_schedule']->uuid
                        ]),
                        "title" => $notif_obj['title'],
                        'text' => "Report Patroli $patrol_type ".$notif_obj['body']." oleh $user untuk lokasi $area_location_name di $site_name"
                    ]
                ]);
            }
        }

        foreach ($dto['patrol_schedule']->manager->siteManagerSecurities() as $row) {
            BroadcastFCMNotification::dispatch([
                "topic" => $row->manager->uuid,
                "data" => [
                    "title" => $notif_obj['title'],
                    "body" => "Report Patroli $patrol_type ".$notif_obj['body']." oleh $user untuk lokasi $area_location_name di $site_name"
                ],
                "other_config" => [
                    "user_id" => $row->manager_id,
                    "source_id" => $dto['patrol_schedule']->patrol_type_id,
                    "notification_type_id" => $dto['patrol_schedule']->patrol_type_id,
                    "is_pending" => $notif_obj['is_pending'],
                    "data" => json_encode([
                        'patrol_schedule_uuid' => $dto['patrol_schedule']->uuid
                    ]),
                    "title" => $notif_obj['title'],
                    'text' => "Report Patroli $patrol_type ".$notif_obj['body']." oleh $user untuk lokasi $area_location_name di $site_name"
                ]
            ]);
        }

        $this->results['data'] = $patrol_schedule['data'];
        $this->results['message'] = "Patrol Schedule pending success";
    }

    public function prepare ($dto) 
    {
        $dto['patrol_schedule_area'] = PatrolScheduleArea::find($this->findIdByUuid(PatrolScheduleArea::query(), $dto['patrol_schedule_area_uuid']));
        $dto['patrol_schedule'] = PatrolSchedule::find($dto['patrol_schedule_area']->patrol_schedule_id);
        $dto['security'] = User::find($this->findIdByUuid(User::query(), $dto['security_uuid']));

        if ($dto['security']->id !== $dto['patrol_schedule_area']->security_id)
        throw new CustomException('Security is not in charge of this patrol schedule', 400);

        if ($dto['patrol_schedule']->status !== 2)
        throw new CustomException('Current Patrol Schedule Status invalid', 400);

        if ($dto['patrol_schedule_area']->status !== 2)
        throw new CustomException('Current Patrol Schedule Area Status invalid', 400);

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        return $dto;
    }

    public function rules ($dto) {
        return [
            'patrol_schedule_area_uuid' => ['required','uuid', new ExistsUuid(new PatrolScheduleArea())],
            'security_uuid' => ['required','uuid', new ExistsUuid(new User())],
        ];
    }

}
