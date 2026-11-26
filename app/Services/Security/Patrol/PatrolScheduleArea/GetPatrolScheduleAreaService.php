<?php

namespace App\Services\Security\Patrol\PatrolScheduleArea;

use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetPatrolScheduleAreaService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'updated_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = PatrolScheduleArea::orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['search_param']) and $dto['search_param'] != null) {
            $model->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%');
        }

        // Filter by Status (numeric code)
        if (isset($dto['status']) && $dto['status'] !== '' && $dto['status'] !== null) {
            $model->where('status', $dto['status']);
        }

        if (isset($dto['statuses']) && $dto['statuses'] !== '') {
            $statuses = explode(',', $dto['statuses']);
            $model->whereIn('status', $statuses);
        }

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereHas('patrolSchedule', function ($dt) use ($dto){
                $dt->whereIn('site_id', $dto['site_id_in']);
            });
        }

        if (isset($dto['patrol_schedule_date_range'])) {
            $date = explode(' to ', $dto['patrol_schedule_date_range']);

            if (!isset($date[1])) {
                $model->where(function ($q) use ($dto,$date) {
                    $date1 = $date[0];
                    $q->where(function ($q) use ($dto, $date1) {
                        $q->whereHas('patrolSchedule', function($q) use ($dto, $date1) {
                            $q->where('datetime',">=",  $date1)->where('datetime','<', $date1+86400);

                            if (isset($dto['null_datetime'])) {
                                $q->orWhere('datetime', null);
                            }
                        });
                    });
                });

            } else {
                $model->where(function ($q) use ($dto,$date) {
                    $date1 = $date[0];
                    $q->where(function ($q) use ($dto, $date1) {
                        $q->whereHas('patrolSchedule', function ($q) use ($dto, $date1) {
                            $q->where('datetime','>=',  $date1);

                            if (isset($dto['null_datetime'])) {
                                $q->orWhere('datetime', null);
                            }
                        });
                    });
                });

                $model->where(function ($q) use ($dto,$date) {
                    $date2 = $date[1];
                    $q->where(function ($q) use ($dto, $date2) {
                        $q->whereHas('patrolSchedule', function ($q) use ($dto, $date2) {
                            $q->where('datetime','<',  $date2+86400);

                            if (isset($dto['null_datetime'])) {
                                $q->orWhere('datetime', null);
                            }
                        });                     
                    });
                });
            }
        }

        if (isset($dto['patrol_schedule_uuid']) and $dto['patrol_schedule_uuid'] != '') {
            // First get the patrol schedule ID from UUID
            $patrol_schedule = \App\Models\Security\Patrol\PatrolSchedule::where('uuid', $dto['patrol_schedule_uuid'])->first();
            if ($patrol_schedule) {
                $model->where('patrol_schedule_id', $patrol_schedule->id);
            }
        }

        if (isset($dto['patrol_schedule_area_uuid']) and $dto['patrol_schedule_area_uuid'] != '') {
            $model->where('uuid', $dto['patrol_schedule_area_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = 'Patrol Schedule Area successfully fetched.';
        $this->results['data'] = $data;
    }
}
