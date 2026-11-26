<?php

namespace App\Services\Security\Patrol;

use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class GetPatrolCounterService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        // total schedule, total area, area selesai, area pending. semua hari ini

        $total_patrol_schedule = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 1)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $total_patrol_schedule_area = PatrolScheduleArea::where('deleted_at', null)
        ->whereHas('patrolSchedule', function ($dt) use ($dto) {
            $dt->whereIn('site_id', $dto['site_id_in'])
            ->where('patrol_type_id', 1)
            ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        });

        $schedule_area_pending = PatrolScheduleArea::where('deleted_at', null)
        ->where('status', 4)
        ->whereHas('patrolSchedule', function ($dt) use ($dto) {
            $dt->whereIn('site_id', $dto['site_id_in'])
            ->where('patrol_type_id', 1)
            ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        });

        $schedule_area_done = PatrolScheduleArea::where('deleted_at', null)
        ->where('status', 5)
        ->whereHas('patrolSchedule', function ($dt) use ($dto) {
            $dt->whereIn('site_id', $dto['site_id_in'])
            ->where('patrol_type_id', 1)
            ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        });

        $total_complaint_schedule = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 2)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $total_patrol_complaint_area = PatrolScheduleArea::where('deleted_at', null)
        ->whereHas('patrolSchedule', function ($dt) use ($dto) {
            $dt->whereIn('site_id', $dto['site_id_in'])
            ->where('patrol_type_id', 2)
            ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        });

        $complaint_area_pending = PatrolScheduleArea::where('deleted_at', null)
        ->where('status', 4)
        ->whereHas('patrolSchedule', function ($dt) use ($dto) {
            $dt->whereIn('site_id', $dto['site_id_in'])
            ->where('patrol_type_id', 2)
            ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        });

        $complaint_area_done = PatrolScheduleArea::where('deleted_at', null)
        ->where('status', 5)
        ->whereHas('patrolSchedule', function ($dt) use ($dto) {
            $dt->whereIn('site_id', $dto['site_id_in'])
            ->where('patrol_type_id', 2)
            ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        });


        if ($dto['user']->userRole->role_id == 7){
            $total_patrol_schedule->whereHas('patrolScheduleAreas', function ($dt) use ($dto){
                $dt->whereHas('securityOnAreaPatrol', function ($item) use ($dto) {
                    $item->where('security_id', $dto['user']->id);
                });
            });

            $total_patrol_schedule_area->whereHas('securityOnAreaPatrol', function ($item) use ($dto) {
                $item->where('security_id', $dto['user']->id);
            });

            $schedule_area_pending->whereHas('securityOnAreaPatrol', function ($item) use ($dto) {
                $item->where('security_id', $dto['user']->id);
            });

            $schedule_area_done->whereHas('securityOnAreaPatrol', function ($item) use ($dto) {
                $item->where('security_id', $dto['user']->id);
            });

            $total_complaint_schedule->whereHas('patrolScheduleAreas', function ($dt) use ($dto){
                $dt->whereHas('securityOnAreaPatrol', function ($item) use ($dto) {
                    $item->where('security_id', $dto['user']->id);
                });
            });

            $total_patrol_complaint_area->whereHas('securityOnAreaPatrol', function ($item) use ($dto) {
                $item->where('security_id', $dto['user']->id);
            });

            $complaint_area_pending->whereHas('securityOnAreaPatrol', function ($item) use ($dto) {
                $item->where('security_id', $dto['user']->id);
            });

            $complaint_area_done->whereHas('securityOnAreaPatrol', function ($item) use ($dto) {
                $item->where('security_id', $dto['user']->id);
            });
        }

        $total_schedule = $total_patrol_schedule->count();
        $total_schedule_area = $total_patrol_schedule_area->count();
        $total_schedule_area_pending = $schedule_area_pending->count();
        $total_schedule_area_done = $schedule_area_done->count();

        $total_complaint = $total_complaint_schedule->count();
        $total_complaint_area = $total_patrol_complaint_area->count();
        $total_complaint_area_pending = $complaint_area_pending->count();
        $total_complaint_area_done = $complaint_area_done->count();

        $this->results['message'] = "Patrol Counter susccessfully fetched!";
        $this->results['data'] = [
            'patrol_schedule' => [
                'total_schedule' => $total_schedule,
                'total_area' => $total_schedule_area,
                'done' => $total_schedule_area_done,
                'pending' => $total_schedule_area_pending
            ],
            'patrol_complaint' => [
                'total_complaint' => $total_complaint,
                'total_area' => $total_complaint_area,
                'done' => $total_complaint_area_done,
                'pending' => $total_complaint_area_pending,
            ]
        ];
    }

    public function prepare($dto)
    {
        $dto['site_id_in'] = [];
        $dto['user'] = User::where('uuid', $dto['user_uuid'])->first();
        if ($dto['user']->userRole->role_id == 1){
            $dto['site_id_in'] = Site::where('deleted_at', null)->pluck('id')->toArray();
        } else {
            $dto['site_id_in'] = $dto['site_id_in'] ?? $dto['user']->arrayOfSiteAccess();
        }

        $dto['start_datetime'] = Carbon::now()->startOfDay()->timestamp;
        $dto['end_datetime'] = Carbon::now()->endOfDay()->timestamp;
        
        return $dto;
    }

    public function rules($dto)
    {
        return [
            'user_uuid' => ['required', 'uuid', new ExistsUuid(new User())],
        ];
    }
}
