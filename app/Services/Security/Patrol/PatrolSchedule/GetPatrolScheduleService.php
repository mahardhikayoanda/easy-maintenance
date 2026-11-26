<?php

namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Models\Security\MasterData\Area;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetPatrolScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'updated_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = PatrolSchedule::orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['search_param']) and $dto['search_param'] != null) {
            $model->where(function ($q) use ($dto) {
                $q->whereHas('patrolTitle', function ($item) use ($dto) {
                    $item->where('title', 'ILIKE','%'.$dto['search_param'].'%');
                })
                ->orWhereHas('site', function ($item) use ($dto) {
                    $item->where('name', 'ILIKE','%'.$dto['search_param'].'%');
                })
                ->orWhereHas('securityPatrolSchedules.security', function ($item) use ($dto) {
                    $item->where('name', 'ILIKE','%'.$dto['search_param'].'%');
                })
                ->orWhereHas('patrolScheduleAreas.patrolScheduleAreaComplaintInformation', function ($item) use ($dto) {
                    $item->where('problem_note', 'ILIKE','%'.$dto['search_param'].'%')
                    ->orWhere('other_information', 'ILIKE','%'.$dto['search_param'].'%');
                })
                ->orWhere('patrol_no','ILIKE','%'.$dto['search_param'].'%');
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

        // Filter by Patrol Type UUID (from filter blade)
        if (isset($dto['patrol_type_uuid']) && $dto['patrol_type_uuid']) {
            $model->whereHas('patrolType', function ($q) use ($dto) {
                $q->where('uuid', $dto['patrol_type_uuid']);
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

        // Filter by Patrol Date Range (expects "start to end" unix range)
        if (isset($dto['patrol_date_range']) && is_string($dto['patrol_date_range']) && strpos($dto['patrol_date_range'], ' to ') !== false) {
            [$start, $end] = array_map('trim', explode('to', $dto['patrol_date_range']));
            if (is_numeric($start) && is_numeric($end)) {
                $model->whereBetween('datetime', [(int)$start, (int)$end]);
            }
        }

        // Filter by security that assigned in patrol schedule
        if (isset($dto['assigned_security_uuid']) && $dto['assigned_security_uuid'] !== '') {
            $assigned_security_id = $this->findIdByUuid(User::query(), $dto['assigned_security_uuid']);
            $model->whereHas('patrolScheduleAreas', function ($dt) use ($assigned_security_id) {
                $dt->whereHas('securityOnAreaPatrol', function ($item) use ($assigned_security_id) {
                    $item->where('security_id', $assigned_security_id);
                });
            });
        }

        if (isset($dto['area_uuid']) and $dto['area_uuid'] !== ''){
            $area_id = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
            $model->whereHas('patrolScheduleAreas', function ($dt) use ($area_id) {
                $dt->where('area_id', $area_id);
            });
        }

        if (isset($dto['patrol_schedule_uuid']) and $dto['patrol_schedule_uuid'] != '') {
            $model->where('uuid', $dto['patrol_schedule_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = 'Patrol Schedule successfully fetched.';
        $this->results['data'] = $data;
    }
}
