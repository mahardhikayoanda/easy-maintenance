<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Exceptions\CustomException;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class ApproveOrRejectUpkeepScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if ($dto['is_approved'] === true){
            $upkeep_schedule = app('UpdateUpkeepScheduleService')->execute([
                'upkeep_schedule_id' => $dto['upkeep_schedule']->id,
                'end_datetime' => Carbon::now()->timestamp,
                'status' => 5,
                'version' => $dto['version'],
                'approved_at' => Carbon::now()->timestamp,
                'approved_by' => $this->findIdByUuid(User::query(), $dto['manager_uuid']),
            ], true);

            foreach ($dto['upkeep_schedule_areas'] as $upkeep_area){
                app('UpdateUpkeepScheduleAreaService')->execute([
                    'upkeep_schedule_area_id' => $upkeep_area->id,
                    'status' => 5,
                    'finish_at' => Carbon::now()->timestamp,
                    'approved_at' => Carbon::now()->timestamp,
                    'approved_by' => $this->findIdByUuid(User::query(), $dto['manager_uuid']),
                    'version' => $upkeep_area->version
                ], true);
            }

            $notif_obj = [
                'title' => "Housekeeping Report Accepted",
                'body' => 'diterima',
                'is_pending' => false
            ];

        } else {
            $upkeep_schedule = app('UpdateUpkeepScheduleService')->execute([
                'upkeep_schedule_id' => $dto['upkeep_schedule']->id,
                'status' => 4,
                'version' => $dto['version'],
                'reject_remark' => $dto['reject_remark'] ?? null,
                'rejected_at' => Carbon::now()->timestamp,
                'rejected_by' => $this->findIdByUuid(User::query(), $dto['manager_uuid']),
            ], true);

            $notif_obj = [
                'title' => "Housekeeping Report Pending",
                'body' => 'ditunda',
                'is_pending' => true
            ];


            foreach ($dto['upkeep_schedule_area_reject'] as $upkeep_area){
                $upkeep_schedule_area = UpkeepScheduleArea::find($this->findIdByUuid(UpkeepScheduleArea::query(), $upkeep_area['uuid']));
                app('UpdateUpkeepScheduleAreaService')->execute([
                    'upkeep_schedule_area_uuid' => $upkeep_area['uuid'],
                    'status' => 4,
                    'reject_remark' => $upkeep_area['reject_remark'],
                    'rejected_at' => Carbon::now()->timestamp,
                    'rejected_by' => $this->findIdByUuid(User::query(), $dto['manager_uuid']),
                    'version' => $upkeep_schedule_area->version
                ], true);
            }
        }

        // notif
        $user = auth()->user()->name;
        $site_name = $dto['upkeep_schedule']->site->name;
        $area_location_name = $dto['upkeep_schedule']->upkeepScheduleAreas[0]->areaLocation->name;
        $upkeep_type = $dto['upkeep_schedule']->upkeep_type_id == 1 ? 'terjadwal' : 'komplain';

        foreach ($dto['upkeep_schedule_areas'] as $item) {
            foreach ($item->housekeepingOnAreaUpkeep as $housekeeping) {
                BroadcastFCMNotification::dispatch([
                    "topic" => $housekeeping->housekeeping->uuid,
                    "data" => [
                        "title" => $notif_obj['title'],
                        "body" => "Report Housekeeping $upkeep_type ".$notif_obj['body']." oleh $user untuk lokasi $area_location_name di $site_name"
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
                        'text' => "Report Housekeeping $upkeep_type ".$notif_obj['body']." oleh $user untuk lokasi $area_location_name di $site_name"
                    ]
                ]);
            }
        }


        foreach ($dto['upkeep_schedule']->manager->siteManagerSecurities() as $row) {
            BroadcastFCMNotification::dispatch([
                "topic" => $row->manager->uuid,
                "data" => [
                    "title" => $notif_obj['title'],
                    "body" => "Report Housekeeping $upkeep_type ".$notif_obj['body']." oleh $user untuk lokasi $area_location_name di $site_name"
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
                    'text' => "Report Housekeeping $upkeep_type ".$notif_obj['body']." oleh $user untuk lokasi $area_location_name di $site_name"
                ]
            ]);
        }

        $this->results['data'] = $upkeep_schedule['data'];
        $this->results['message'] = "Upkeep Schedule approval done successfully";
    }

    public function prepare ($dto) 
    {
        $dto['upkeep_schedule'] = UpkeepSchedule::find($this->findIdByUuid(UpkeepSchedule::query(), $dto['upkeep_schedule_uuid']));
        $dto['upkeep_schedule_areas'] = $dto['upkeep_schedule']->upkeepScheduleAreas;

        if ($dto['upkeep_schedule']->status !== 3)
        throw new CustomException('Current Upkeep Schedule Status invalid', 400);

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        return $dto;
    }

    public function rules ($dto) {
        return [
            'upkeep_schedule_uuid' => ['required','uuid', new ExistsUuid(new UpkeepSchedule())],
            'manager_uuid' => ['required','uuid', new ExistsUuid(new User())],
        ];
    }

}
