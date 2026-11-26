<?php

namespace App\Services\Security\Patrol;

use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class GetPatrolStatusCounterService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        // total schedule, total area, area selesai, area pending. semua hari ini

        $schedule_baru = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 1)
        ->where('status', 1)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $schedule_berjalan = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 1)
        ->where('status', 2)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $schedule_approval = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 1)
        ->where('status', 3)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $schedule_tunda = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 1)
        ->where('status', 4)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $schedule_selesai = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 1)
        ->where('status', 5)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $schedule_reject = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 1)
        ->where('status', 6)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $complaint_baru = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 2)
        ->where('status', 1)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $complaint_berjalan = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 2)
        ->where('status', 2)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $complaint_approval = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 2)
        ->where('status', 3)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $complaint_tunda = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 2)
        ->where('status', 4)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $complaint_selesai = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 2)
        ->where('status', 5)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $complaint_reject = PatrolSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('patrol_type_id', 2)
        ->where('status', 6)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        

        $total_schedule_baru = $schedule_baru->count();
        $total_schedule_berjalan = $schedule_berjalan->count();
        $total_schedule_approval = $schedule_approval->count();
        $total_schedule_tunda = $schedule_tunda->count();
        $total_schedule_selesai = $schedule_selesai->count();
        $total_schedule_reject = $schedule_reject->count();

        $total_complaint_baru = $complaint_baru->count();
        $total_complaint_berjalan = $complaint_berjalan->count();
        $total_complaint_approval = $complaint_approval->count();
        $total_complaint_tunda = $complaint_tunda->count();
        $total_complaint_selesai = $complaint_selesai->count();
        $total_complaint_reject = $complaint_reject->count();
        
        

        $this->results['message'] = "Patrol Counter susccessfully fetched!";
        $this->results['data'] = [
            'schedule' => [
                'baru' => $total_schedule_baru,
                'berjalan' => $total_schedule_berjalan,
                'tunda' => $total_schedule_approval,
                'approval' => $total_schedule_tunda,
                'selesai' => $total_schedule_selesai,
                'reject' => $total_schedule_reject,
            ],
            'complaint' => [
                'baru' => $total_complaint_baru,
                'berjalan' => $total_complaint_berjalan,
                'tunda' => $total_complaint_approval,
                'approval' => $total_complaint_tunda,
                'selesai' => $total_complaint_selesai,
                'reject' => $total_complaint_reject,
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
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $dto['side_id_in'] = [$dto['site_id']];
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
