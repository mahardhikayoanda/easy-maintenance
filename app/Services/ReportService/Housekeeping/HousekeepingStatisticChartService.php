<?php
namespace App\Services\ReportService\Housekeeping;

use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HousekeepingStatisticChartService extends DefaultService implements ServiceInterface 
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
        } else if ($dto['filter_type'] == 'Perawatan') {        
            $query = $this->upkeepSelesaiQuery(
                $dto['date_start'],
                $dto['date_end'],
                $dto['search_param'] ?? null
            );
        } else if ($dto['filter_type'] == 'Komplain') {        
            $query = $this->upkeepComplaintSelesaiQuery(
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
            select count (*) from hsk_atd_attendances
            where created_at between $date_start and $date_end
            and type = 'check_in'
            and housekeeping_id = users.id
        )
        FROM
            users
            JOIN user_roles ur ON users.ID = ur.user_id
            where users.deleted_at is null
            $search_filter
            and ur.role_id = 8
            order by users.name asc";
    }

    private function upkeepSelesaiQuery ($date_start, $date_end, $search_param = null) 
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
            select count (*) from hsk_upk_upkeep_schedule_areas upk_area
            join hsk_upk_upkeep_schedules upk_sch on upk_area.upkeep_schedule_id = upk_sch.id
            join hsk_upk_housekeeping_on_area_upkeeps hsk_on on hsk_on.upkeep_schedule_area_id = upk_area.id
            where upk_sch.datetime between $date_start and $date_end
            and upk_area.status = 5
            and hsk_on.housekeeping_id = users.id
            and upk_sch.deleted_at is null
            and upk_area.deleted_at is null
        )
        FROM
            users
            JOIN user_roles ur ON users.ID = ur.user_id
            where users.deleted_at is null
            $search_filter
            and ur.role_id = 8
            order by users.name asc";
    }

    private function upkeepComplaintSelesaiQuery ($date_start, $date_end, $search_param = null) 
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
            select count (*) from hsk_upk_upkeep_schedule_areas upk_area
            join hsk_upk_upkeep_schedules upk_sch on upk_area.upkeep_schedule_id = upk_sch.id
            join hsk_upk_housekeeping_on_area_upkeeps hsk_on on hsk_on.upkeep_schedule_area_id = upk_area.id
            where upk_sch.datetime between $date_start and $date_end
            and upk_area.status = 5
            and hsk_on.housekeeping_id = users.id
            and upk_sch.deleted_at is null
            and upk_area.deleted_at is null
            and upk_sch.upkeep_type_id = 2
        )
        FROM
            users
            JOIN user_roles ur ON users.ID = ur.user_id
            where users.deleted_at is null
            $search_filter
            and ur.role_id = 8
            order by users.name asc";
    }
}
