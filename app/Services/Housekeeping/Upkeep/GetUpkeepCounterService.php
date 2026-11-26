<?php

namespace App\Services\Housekeeping\Upkeep;

use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class GetUpkeepCounterService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        // total schedule, total area, area selesai, area pending. semua hari ini

        $total_upkeep_schedule = UpkeepSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('upkeep_type_id', 1)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $total_upkeep_schedule_area = UpkeepScheduleArea::where('deleted_at', null)
        ->whereHas('upkeepSchedule', function ($dt) use ($dto) {
            $dt->whereIn('site_id', $dto['site_id_in'])
            ->where('upkeep_type_id', 1)
            ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        });

        $schedule_area_pending = UpkeepScheduleArea::where('deleted_at', null)
        ->where('status', 4)
        ->whereHas('upkeepSchedule', function ($dt) use ($dto) {
            $dt->whereIn('site_id', $dto['site_id_in'])
            ->where('upkeep_type_id', 1)
            ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        });

        $schedule_area_done = UpkeepScheduleArea::where('deleted_at', null)
        ->where('status', 5)
        ->whereHas('upkeepSchedule', function ($dt) use ($dto) {
            $dt->whereIn('site_id', $dto['site_id_in'])
            ->where('upkeep_type_id', 1)
            ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        });

        ////////////////////////////////////////////////////////////////////////////////////////////////////

        $total_complaint_schedule = UpkeepSchedule::where('deleted_at', null)
        ->whereIn('site_id', $dto['site_id_in'])
        ->where('upkeep_type_id', 2)
        ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);

        $total_upkeep_complaint_area = UpkeepScheduleArea::where('deleted_at', null)
        ->whereHas('upkeepSchedule', function ($dt) use ($dto) {
            $dt->whereIn('site_id', $dto['site_id_in'])
            ->where('upkeep_type_id', 2)
            ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        });

        $complaint_area_pending = UpkeepScheduleArea::where('deleted_at', null)
        ->where('status', 4)
        ->whereHas('upkeepSchedule', function ($dt) use ($dto) {
            $dt->whereIn('site_id', $dto['site_id_in'])
            ->where('upkeep_type_id', 2)
            ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        });

        $complaint_area_done = UpkeepScheduleArea::where('deleted_at', null)
        ->where('status', 5)
        ->whereHas('upkeepSchedule', function ($dt) use ($dto) {
            $dt->whereIn('site_id', $dto['site_id_in'])
            ->where('upkeep_type_id', 2)
            ->whereBetween('datetime', [$dto['start_datetime'], $dto['end_datetime']]);
        });


        if ($dto['user']->userRole->role_id == 7){
            $total_upkeep_schedule->whereHas('upkeepScheduleAreas', function ($dt) use ($dto){
                $dt->whereHas('housekeepingOnAreaUpkeep', function ($item) use ($dto) {
                    $item->where('housekeeping_id', $dto['user']->id);
                });
            });

            $total_upkeep_schedule_area->whereHas('housekeepingOnAreaUpkeep', function ($item) use ($dto) {
                $item->where('housekeeping_id', $dto['user']->id);
            });

            $schedule_area_pending->whereHas('housekeepingOnAreaUpkeep', function ($item) use ($dto) {
                $item->where('housekeeping_id', $dto['user']->id);
            });

            $schedule_area_done->whereHas('housekeepingOnAreaUpkeep', function ($item) use ($dto) {
                $item->where('housekeeping_id', $dto['user']->id);
            });

            ////////////////////////////////////////////////////////////////////////////////////////////////////

            $total_complaint_schedule->whereHas('upkeepScheduleAreas', function ($dt) use ($dto){
                $dt->whereHas('housekeepingOnAreaUpkeep', function ($item) use ($dto) {
                    $item->where('housekeeping_id', $dto['user']->id);
                });
            });

            $total_upkeep_complaint_area->whereHas('housekeepingOnAreaUpkeep', function ($item) use ($dto) {
                $item->where('housekeeping_id', $dto['user']->id);
            });

            $complaint_area_pending->whereHas('housekeepingOnAreaUpkeep', function ($item) use ($dto) {
                $item->where('housekeeping_id', $dto['user']->id);
            });

            $complaint_area_done->whereHas('housekeepingOnAreaUpkeep', function ($item) use ($dto) {
                $item->where('housekeeping_id', $dto['user']->id);
            });
        }

        $total_schedule = $total_upkeep_schedule->count();
        $total_schedule_area = $total_upkeep_schedule_area->count();
        $total_schedule_area_pending = $schedule_area_pending->count();
        $total_schedule_area_done = $schedule_area_done->count();

        $total_complaint = $total_complaint_schedule->count();
        $total_complaint_area = $total_upkeep_complaint_area->count();
        $total_complaint_area_pending = $complaint_area_pending->count();
        $total_complaint_area_done = $complaint_area_done->count();

        $this->results['message'] = "Upkeep Counter susccessfully fetched!";
        $this->results['data'] = [
            'upkeep_schedule' => [
                'total_schedule' => $total_schedule,
                'total_area' => $total_schedule_area,
                'done' => $total_schedule_area_done,
                'pending' => $total_schedule_area_pending
            ],
            'upkeep_complaint' => [
                'total_complaint' => $total_complaint,
                'total_area' => $total_complaint_area,
                'done' => $total_complaint_area_done,
                'pending' => $total_complaint_area_pending,
            ]
        ];
    }

    public function prepare($dto)
    {
        $dto['user'] = User::where('uuid', $dto['user_uuid'])->first();
        if ($dto['user']->userRole->role_id == 1){
            $dto['site_id_in'] = Site::where('deleted_at', null)->pluck('id')->toArray();
        } else {
            $dto['site_id_in'] = $dto['user']->arrayOfSiteAccess();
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
