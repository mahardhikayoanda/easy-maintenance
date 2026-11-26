<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetUpkeepScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'updated_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = UpkeepSchedule::orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['search_param']) and $dto['search_param'] != null) {
            $model->where(function ($q) use ($dto) {
                $q->whereHas('upkeepTitle', function ($item) use ($dto) {
                    $item->where('title', 'ILIKE','%'.$dto['search_param'].'%');
                })
                ->orWhereHas('site', function ($item) use ($dto) {
                    $item->where('name', 'ILIKE','%'.$dto['search_param'].'%');
                })
                ->orWhereHas('housekeepingUpkeepSchedules.housekeeping', function ($item) use ($dto) {
                    $item->where('name', 'ILIKE','%'.$dto['search_param'].'%');
                })
                ->orWhereHas('upkeepScheduleAreas.upkeepScheduleAreaComplaintInformation', function ($item) use ($dto) {
                    $item->where('problem_note', 'ILIKE','%'.$dto['search_param'].'%')
                    ->orWhere('other_information', 'ILIKE','%'.$dto['search_param'].'%');
                })
                ->orWhere('upkeep_no','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        // Filter by Site Access List (IDs)
        if (isset($dto['site_id_in']) && is_array($dto['site_id_in']) && count($dto['site_id_in']) > 0) {
            $model->whereIn('site_id', $dto['site_id_in']);
        }

        // Filter by specific Site UUID (from filter blade)
        if (isset($dto['site_uuid']) && $dto['site_uuid']) {
            $model->whereHas('site', function ($q) use ($dto) {
                $q->where('uuid', $dto['site_uuid']);
            });
        }

        // Filter by Upkeep Type UUID (from filter blade)
        if (isset($dto['upkeep_type_uuid']) && $dto['upkeep_type_uuid']) {
            $model->whereHas('upkeepType', function ($q) use ($dto) {
                $q->where('uuid', $dto['upkeep_type_uuid']);
            });
        }

        // Filter by Status (numeric code)
        if (isset($dto['status']) && $dto['status'] !== '' && $dto['status'] !== null) {
            $model->where('status', $dto['status']);
        }

        if (isset($dto['statuses']) && $dto['statuses'] !== '') {
            $statuses = explode(',', $dto['statuses']);
            $model->whereIn('status', $statuses);
        }

        // Filter by Upkeep Date Range (expects "start to end" unix range)
        if (isset($dto['upkeep_date_range']) && is_string($dto['upkeep_date_range']) && strpos($dto['upkeep_date_range'], ' to ') !== false) {
            [$start, $end] = array_map('trim', explode('to', $dto['upkeep_date_range']));
            if (is_numeric($start) && is_numeric($end)) {
                $model->whereBetween('datetime', [(int)$start, (int)$end]);
            }
        }

        // Filter by housekeeping that assigned in upkeep schedule
        if (isset($dto['assigned_housekeeping_uuid']) && $dto['assigned_housekeeping_uuid'] !== '') {
            $assigned_housekeeping_id = $this->findIdByUuid(User::query(), $dto['assigned_housekeeping_uuid']);
            $model->whereHas('upkeepScheduleAreas', function ($dt) use ($assigned_housekeeping_id) {
                $dt->whereHas('housekeepingOnAreaUpkeep', function ($item) use ($assigned_housekeeping_id) {
                    $item->where('housekeeping_id', $assigned_housekeeping_id);
                });
            });
        }

        if (isset($dto['area_uuid']) and $dto['area_uuid'] !== ''){
            $area_id = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
            $model->whereHas('upkeepScheduleAreas', function ($dt) use ($area_id) {
                $dt->where('area_id', $area_id);
            });
        }

        if (isset($dto['upkeep_schedule_uuid']) and $dto['upkeep_schedule_uuid'] != '') {
            $model->where('uuid', $dto['upkeep_schedule_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = 'Upkeep Schedule successfully fetched.';
        $this->results['data'] = $data;
    }
}
