<?php
namespace App\Services\AttendanceService;

use App\Helpers\DateTime;
use App\Models\Attendance;
use App\Models\FileStorage;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetAttendance extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'created_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'asc';

        $model = Attendance::where('deleted_at',null)
        ->orderBy($dto['sort_by'] ,$dto['sort_type'] )
        ->with('user','selfieIn','selfieOut')
        ->where('deleted_at',null);

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                // $q->where('name','ILIKE','%'.$dto['search_param'].'%')
                // ->orWhere('code','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['user_uuid'])) {
            $user_id = $this->findIdByUuid(User::query(), $dto['user_uuid']);
            $model->where('user_id',$user_id);
        }

        if (isset($dto['site_id_in']) && is_array($dto['site_id_in']) && !empty($dto['site_id_in']) && !have_permission('site_akses_ke_semua_site')) {
            $model->whereHas('user', function ($query) use ($dto) {
                $query->where(function ($q) use ($dto) {
                    // Technicians
                    $q->whereHas('technicianIsInChargeOfSite', function ($subQuery) use ($dto) {
                        $subQuery->whereIn('site_id', $dto['site_id_in']);
                    })
                    // Managers
                    ->orWhereHas('managerIsInChargeOfSite', function ($subQuery) use ($dto) {
                        $subQuery->whereIn('site_id', $dto['site_id_in']);
                    })
                    // Admins
                    ->orWhereHas('adminIsInChargeOfSite', function ($subQuery) use ($dto) {
                        $subQuery->whereIn('site_id', $dto['site_id_in']);
                    })
                    // Customer Service
                    ->orWhereHas('customerServiceIsInChargeOfSite', function ($subQuery) use ($dto) {
                        $subQuery->whereIn('site_id', $dto['site_id_in']);
                    });
                });
            });
        }

        if (isset($dto['site_uuid'])) {
            $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $model->whereHas('user', function ($query) use ($site_id) {
                $query->whereHas('technicianIsInChargeOfSite', function ($subQuery) use ($site_id) {
                    $subQuery->where('site_id', $site_id);
                })
                ->orWhereHas('managerIsInChargeOfSite', function ($subQuery) use ($site_id) {
                    $subQuery->where('site_id', $site_id);
                })
                ->orWhereHas('adminIsInChargeOfSite', function ($subQuery) use ($site_id) {
                    $subQuery->where('site_id', $site_id);
                })
                ->orWhereHas('customerServiceIsInChargeOfSite', function ($subQuery) use ($site_id) {
                    $subQuery->where('site_id', $site_id);
                });
            });
        }

        if (isset($dto['start_absence_schedule'])) {
            $model->where('absent_schedule','>=',$dto['start_absence_schedule']);
        }

        if (isset($dto['end_absence_schedule'])) {
            $model->where('absent_schedule','<=',$dto['end_absence_schedule']);
        }

        if (isset($dto['attendance_date_range'])) {
            $date = explode(' to ', $dto['attendance_date_range']);
            if (!isset($date[1])) {
                    $model->where(function ($q) use ($dto,$date) {
                        $date1 = $date[0];
                        $q->where(function($q) use ($date1) {
                            $q->where('absent_schedule',">=",  $date1)->where('absent_schedule','<', $date1+86400);
                        });
                    });

            }else  {
                $model->where(function ($q) use ($dto,$date) {
                    $date1 = $date[0];
                    $q->where('absent_schedule','>=',  $date1);
                });
                $model->where(function ($q) use ($dto,$date) {
                    $date2 = $date[1];
                    $q->where('absent_schedule','<',  $date2+86400);
                });
            }

        }

        if (isset($dto['user_uuid'])) {
            $user_id = $this->findIdByUuid(User::query(), $dto['user_uuid']);
            $model->where('user_id',$user_id);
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
                $item->site_name = Site::whereIn('id', $item->user->arrayOfSiteAccess())->pluck('name');
                return $item;
            });
        }

        $this->results['message'] = "Attendance successfully fetch";
        $this->results['data'] = $data;
    }


    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [

        ];
    }

}
