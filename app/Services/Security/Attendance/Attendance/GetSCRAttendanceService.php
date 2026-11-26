<?php

namespace App\Services\Security\Attendance\Attendance;

use App\Models\Security\Attendance\Attendance;
use App\Models\Security\Site\SiteSecurity;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class GetSCRAttendanceService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'created_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = Attendance::orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['search_param']) and $dto['search_param'] != null) {
            $model->whereHas('security', function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['security_id']) or isset($dto['security_uuid'])) {
            $security_id = $dto['security_id'] ?? $this->findIdByUuid(User::query(), $dto['security_uuid']);
            $model->where('security_id', $security_id);
        }

        if (isset($dto['site_uuid'])) {
            $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $security_ids = SiteSecurity::where('site_id', $site_id)->pluck('security_id');
            $model->whereIn('security_id', $security_ids);
        }

        if (isset($dto['site_id_in']) && is_array($dto['site_id_in']) && !empty($dto['site_id_in'])) {
            $security_ids = SiteSecurity::whereIn('site_id', $dto['site_id_in'])->pluck('security_id');
            $model->whereIn('security_id', $security_ids);
        }

        if (isset($dto['date'])) {
            $start_day = Carbon::parse($dto['date'])->startOfDay()->format('U');
            $end_day = Carbon::parse($dto['date'])->endOfDay()->format('U');
            $model->whereBetween('created_at', [$start_day, $end_day]);
        }

        if (isset($dto['attendance_date_range'])) {
            $date = explode(' to ', $dto['attendance_date_range']);
            if (!isset($date[1])) {
                $model->where(function ($q) use ($date) {
                    $date1 = $date[0];
                    $q->where('created_at',">=",  $date1)->where('created_at','<', $date1+86400);
                });
            } else  {
                $model->where(function ($q) use ($date) {
                    $date1 = $date[0];
                    $q->where('created_at','>=',  $date1);
                });
                $model->where(function ($q) use ($date) {
                    $date2 = $date[1];
                    $q->where('created_at','<',  $date2+86400);
                });
            }
        }

        if (isset($dto['attendance_uuid']) and $dto['attendance_uuid'] != '') {
            $model->where('uuid', $dto['attendance_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        if (isset($dto['with_site'])) {
            $data = $data->map(function ($item) {
                $item->site_name = Site::whereIn('id', $item->security->arrayOfSiteAccess())->pluck('name');
                return $item;
            });
        }

        $this->results['message'] = 'Attendance successfully fetched.';
        $this->results['data'] = $data;
    }
}
