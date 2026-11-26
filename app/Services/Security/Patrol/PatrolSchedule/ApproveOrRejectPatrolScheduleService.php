<?php
namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Exceptions\CustomException;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class ApproveOrRejectPatrolScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if ($dto['is_approved'] === true){
            $patrol_schedule = app('UpdatePatrolScheduleService')->execute([
                'patrol_schedule_id' => $dto['patrol_schedule']->id,
                'end_datetime' => Carbon::now()->timestamp,
                'status' => 5,
                'version' => $dto['version'],
                'approved_at' => Carbon::now()->timestamp,
                'approved_by' => $this->findIdByUuid(User::query(), $dto['manager_uuid']),
            ], true);

            foreach ($dto['patrol_schedule_areas'] as $patrol_area){
                app('UpdatePatrolScheduleAreaService')->execute([
                    'patrol_schedule_area_id' => $patrol_area->id,
                    'status' => 5,
                    'finish_at' => Carbon::now()->timestamp,
                    'approved_at' => Carbon::now()->timestamp,
                    'approved_by' => $this->findIdByUuid(User::query(), $dto['manager_uuid']),
                    'version' => $patrol_area->version
                ], true);
            }

            $notif_obj = [
                'title' => "Patrol Report Accepted",
                'body' => 'diterima',
                'is_pending' => false
            ];

        } else {
            $patrol_schedule = app('UpdatePatrolScheduleService')->execute([
                'patrol_schedule_id' => $dto['patrol_schedule']->id,
                'status' => 6,
                'version' => $dto['version'],
                'reject_remark' => $dto['reject_remark'] ?? null,
                'rejected_at' => Carbon::now()->timestamp,
                'rejected_by' => $this->findIdByUuid(User::query(), $dto['manager_uuid']),
            ], true);

            $notif_obj = [
                'title' => "Patrol Report Reject",
                'body' => 'ditolak',
                'is_pending' => false
            ];

            foreach ($dto['patrol_schedule_area_reject'] as $patrol_area){
                $patrol_schedule_area = PatrolScheduleArea::find($this->findIdByUuid(PatrolScheduleArea::query(), $patrol_area['uuid']));
                app('UpdatePatrolScheduleAreaService')->execute([
                    'patrol_schedule_area_uuid' => $patrol_area['uuid'],
                    'status' => 6,
                    'reject_remark' => $patrol_area['reject_remark'],
                    'rejected_at' => Carbon::now()->timestamp,
                    'rejected_by' => $this->findIdByUuid(User::query(), $dto['manager_uuid']),
                    'version' => $patrol_schedule_area->version
                ], true);
            }
        }

        // notif
        $user = auth()->user()->name;
        $site_name = $dto['patrol_schedule']->site->name;
        $area_location_name = $dto['patrol_schedule']->patrolScheduleAreas[0]->areaLocation->name;
        $patrol_type = $dto['patrol_schedule']->patrol_type_id == 1 ? 'terjadwal' : 'komplain';

        foreach ($dto['patrol_schedule_areas'] as $item) {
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
        $this->results['message'] = "Patrol Schedule approval successfully requested";
    }

    public function prepare ($dto) 
    {
        $dto['patrol_schedule'] = PatrolSchedule::find($this->findIdByUuid(PatrolSchedule::query(), $dto['patrol_schedule_uuid']));
        $dto['patrol_schedule_areas'] = $dto['patrol_schedule']->patrolScheduleAreas;

        if ($dto['patrol_schedule']->status !== 3)
        throw new CustomException('Current Patrol Schedule Status invalid', 400);

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        return $dto;
    }

    public function rules ($dto) {
        return [
            'patrol_schedule_uuid' => ['required','uuid', new ExistsUuid(new PatrolSchedule())],
            'manager_uuid' => ['required','uuid', new ExistsUuid(new User())],
        ];
    }

}
