<?php
namespace App\Services\ReportService\Security;

use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SecurityStatisticChartService extends DefaultService implements ServiceInterface 
{
    public function process ($dto) 
    {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        
        if ($dto['filter_type'] == 'Kehadiran') {
            $query = $this->kehadiranQuery(
                $dto['date_start'],
                $dto['date_end'],
                $dto['search_param'] ?? null
            );
        } else if ($dto['filter_type'] == 'Patroli') {        
            $query = $this->patrolSelesaiQuery(
                $dto['date_start'],
                $dto['date_end'],
                $dto['search_param'] ?? null
            );
        } else if ($dto['filter_type'] == 'Komplain') {        
            $query = $this->patrolComplaintSelesaiQuery(
                $dto['date_start'],
                $dto['date_end'],
                $dto['search_param'] ?? null
            );
        }

        $model = collect(DB::select($query));

        $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
        $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
        $this->results['data'] = $model->values();
    }

    public function prepare($dto)
    {
        $current_year = Carbon::now()->year;
        $dto['date_start'] = Carbon::create($current_year, $dto['month_int'], 1)->startOfMonth()->timestamp;
        $dto['date_end'] = Carbon::create($current_year, $dto['month_int'], 1)->endOfMonth()->timestamp;

        return $dto;
    }

    private function kehadiranQuery ($date_start, $date_end, $search_param = null) 
    {
        $search_filter = '';
        if ($search_param) {
            $search_param = strtolower($search_param);
            $search_filter = "and lower(users.name) like '%$search_param%'";
        }

        return "SELECT
        users.name,
        'Kehadiran' as category,
        (
            select count (*) from scr_atd_attendances
            where created_at between $date_start and $date_end
            and type = 'check_in'
            and security_id = users.id
        )
        FROM
            users
            JOIN user_roles ur ON users.ID = ur.user_id
            where users.deleted_at is null
            $search_filter
            and ur.role_id = 7
            order by users.name asc";
    }

    private function patrolSelesaiQuery ($date_start, $date_end, $search_param = null) 
    {
        $search_filter = '';
        if ($search_param) {
            $search_param = strtolower($search_param);
            $search_filter = "and lower(users.name) like '%$search_param%'";
        }
        return "SELECT
        users.name,
        'Patroli' as category,
        (
            select count (*) from scr_ptr_patrol_schedule_areas ptr_area
            join scr_ptr_patrol_schedules ptr_sch on ptr_area.patrol_schedule_id = ptr_sch.id
            join scr_ptr_security_on_area_patrols scr_on on scr_on.patrol_schedule_area_id = ptr_area.id
            where ptr_sch.datetime between $date_start and $date_end
            and ptr_area.status = 5
            and scr_on.security_id = users.id
            and ptr_sch.deleted_at is null
            and ptr_area.deleted_at is null
        )
        FROM
            users
            JOIN user_roles ur ON users.ID = ur.user_id
            where users.deleted_at is null
            $search_filter
            and ur.role_id = 7
            order by users.name asc";
    }

    private function patrolComplaintSelesaiQuery ($date_start, $date_end, $search_param = null) 
    {
        $search_filter = '';
        if ($search_param) {
            $search_param = strtolower($search_param);
            $search_filter = "and lower(users.name) like '%$search_param%'";
        }
        return "SELECT
        users.name,
        'Komplain' as category,
        (
            select count (*) from scr_ptr_patrol_schedule_areas ptr_area
            join scr_ptr_patrol_schedules ptr_sch on ptr_area.patrol_schedule_id = ptr_sch.id
            join scr_ptr_security_on_area_patrols scr_on on scr_on.patrol_schedule_area_id = ptr_area.id
            where ptr_sch.datetime between $date_start and $date_end
            and ptr_area.status = 5
            and scr_on.security_id = users.id
            and ptr_sch.deleted_at is null
            and ptr_area.deleted_at is null
            and ptr_sch.patrol_type_id = 2
        )
        FROM
            users
            JOIN user_roles ur ON users.ID = ur.user_id
            where users.deleted_at is null
            $search_filter
            and ur.role_id = 7
            order by users.name asc";
    }
}
