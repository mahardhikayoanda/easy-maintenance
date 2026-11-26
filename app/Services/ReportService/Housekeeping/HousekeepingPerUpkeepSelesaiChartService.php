<?php
namespace App\Services\ReportService\Housekeeping;

use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Site;

class HousekeepingPerUpkeepSelesaiChartService extends DefaultService implements ServiceInterface {

    public function process ($input_dto) {
        $param = $input_dto;
        $type = $param['filter_type'] ;

        $site_filter = '';
        $site_filter_2 = '';
        if (isset($input_dto['site_uuid'])) {
            $site_id = $this->findIdByUuid(Site::query(), $input_dto['site_uuid']);
            $site_filter = ' and B.site_id = '. $site_id;
            $site_filter_2 = ' and C.site_id = '. $site_id;
        }
        $site_id_in_filter = '';
        $site_id_in_filter_2 = '';
        if (isset($input_dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $str = implode (", ", $input_dto['site_id_in']);
            $site_id_in_filter = ' and B.site_id in ('. $str.')';
            $site_id_in_filter_2 = ' and C.site_id in ('. $str.')';
        }
        $area_location_filter = '';
        if (isset($input_dto['area_location_uuid'])) {
            $area_location_id = $this->findIdByUuid(AreaLocation::query(), $input_dto['area_location_uuid']);
            $area_location_filter = ' and A.area_location_id = '. $area_location_id;
        }
        $area_filter = '';
        if (isset($input_dto['area_uuid'])) {
            $area_id = $this->findIdByUuid(Area::query(), $input_dto['area_uuid']);
            $area_filter = ' and A.area_id = '. $area_id;
        }
        
        if ($param['filter_type'] == 'day') {
            [$date_start, $date_end ] = explode(' to ', $param['date_range']);
            $date_start = $date_start;
            $date_end = $date_end ?? $date_start;
            $query = $this->dailyQuery(
                $type,
                $site_filter_2,
                $site_id_in_filter_2,
                $site_filter,
                $site_id_in_filter,
                $date_start,
                $date_end,
                $area_location_filter,
                $area_filter
            );

        }else {
            $date_start = (isset($param['filter_type']) and $param['filter_type'] == 'year') ? "2022-01-01" : $input_dto['year']."-01-01";
            $date_end = $input_dto['year']."-12-31";
            $query = $this->monthlyQuery(
                $type,
                $site_filter_2,
                $site_id_in_filter_2,
                $site_filter,
                $site_id_in_filter,
                $date_start,
                $date_end,
                $area_location_filter,
                $area_filter
            );
        }

        $this->results['data'] = $result = collect(DB::select($query));

        $this->results['data'] = [ 
            'categories' => $result->pluck('date_trunc')->transform(function ($dt) use ($param) {
                if (isset($param['filter_type']) and $param['filter_type'] == 'year') 
                    return Carbon::parse($dt)->format('Y');
                else if (isset($param['filter_type']) and $param['filter_type'] == 'day') 
                    return Carbon::parse($dt)->format('d/M/Y');
                else 
                    return Carbon::parse($dt)->format('M/y');
                return $dt;
            }),
            'series' => [
                [
                    "name" => "Housekeeping",
                    "data" => $result->pluck('count_housekeeping')
                ],
                [
                    "name" => "Upkeep Terjadwal Selesai",
                    "data" => $result->pluck('count_upkeep_schedule_done')
                ],
                [
                    "name" => "Upkeep Terjadwal",
                    "data" => $result->pluck('count_upkeep_schedule')
                ],
                [
                    "name" => "Upkeep Komplain Selesai",
                    "data" => $result->pluck('count_upkeep_complaint_done')
                ],
                [
                    "name" => "Upkeep Komplain",
                    "data" => $result->pluck('count_upkeep_complaint')
                ],
                [
                    "name" => "Upkeep Tunda",
                    "data" => $result->pluck('count_upkeep_complaint_tunda')
                ],
                [
                    "name" => "Upkeep Approval",
                    "data" => $result->pluck('count_upkeep_complaint_approval')
                ],
            ]
        ];

    }

    private function dailyQuery (
        $type,
        $site_filter_2,
        $site_id_in_filter_2,
        $site_filter,
        $site_id_in_filter,
        $date_start,
        $date_end,
        $area_location_filter,
        $area_filter,
    ) {
        $date_start+=86400;
        $date_end+=86400;
        return "SELECT
        to_char( DATE_TRUNC( 'month', date_trunc( 'day', dd ) :: DATE ), 'Mon YYYY' ) AS MONTH,date_trunc( 'day', dd ) :: date,
        (SELECT COUNT
        ( * )
        FROM
        users A
        join user_roles B on A.id = B.user_id
        join hsk_st_site_housekeepings C on A.id = C.housekeeping_id
        WHERE
        B.role_id = 7
        $site_filter_2
        $site_id_in_filter_2
        AND (deleted_at IS NULL
        OR ( deleted_at IS NOT NULL and to_timestamp(deleted_at) :: date NOT BETWEEN '2022-01-01' :: date AND date_trunc( 'day', dd ) :: date ) )
        AND ( to_timestamp(created_at):: date <= date_trunc( 'day', dd ) :: date
        AND date_trunc( 'day', dd ) :: date <= now()::date  ) ) AS count_housekeeping,


        (SELECT COUNT
        ( * )
        FROM
        hsk_upk_upkeep_schedule_areas
        A JOIN hsk_upk_upkeep_schedules B on A.upkeep_schedule_id = B.id
        JOIN hsk_md_area_locations C ON A.area_location_id = C.id
        JOIN hsk_md_areas D ON A.area_id = D.id
        WHERE
        A.status = 5
        $site_filter
        $site_id_in_filter
        $area_location_filter
        $area_filter
        AND B.upkeep_type_id = 1
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: date = date_trunc( 'day', dd ) :: date )
        ) as count_upkeep_schedule_done,


        (SELECT COUNT
        ( * )
        FROM
        hsk_upk_upkeep_schedule_areas
        A JOIN hsk_upk_upkeep_schedules B on A.upkeep_schedule_id = B.id
        JOIN hsk_md_area_locations C ON A.area_location_id = C.id
        JOIN hsk_md_areas D ON A.area_id = D.id
        WHERE
        B.upkeep_type_id = 1
        $site_filter
        $site_id_in_filter
        $area_location_filter
        $area_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: date = date_trunc( 'day', dd ) :: date )
        ) as count_upkeep_schedule,


        (SELECT COUNT
        ( * )
        FROM
        hsk_upk_upkeep_schedule_areas
        A JOIN hsk_upk_upkeep_schedules B on A.upkeep_schedule_id = B.id
        JOIN hsk_md_area_locations C ON A.area_location_id = C.id
        JOIN hsk_md_areas D ON A.area_id = D.id
        WHERE
        A.status = 5
        $site_filter
        $site_id_in_filter
        $area_location_filter
        $area_filter
        AND B.upkeep_type_id = 2
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: date = date_trunc( 'day', dd ) :: date )
        ) as count_upkeep_complaint_done,


        (SELECT COUNT
        ( * )
        FROM
        hsk_upk_upkeep_schedule_areas
        A JOIN hsk_upk_upkeep_schedules B on A.upkeep_schedule_id = B.id
        JOIN hsk_md_area_locations C ON A.area_location_id = C.id
        JOIN hsk_md_areas D ON A.area_id = D.id
        WHERE
        B.upkeep_type_id = 2
        $site_filter
        $site_id_in_filter
        $area_location_filter
        $area_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: date = date_trunc( 'day', dd ) :: date )
        ) as count_upkeep_complaint,


        (SELECT COUNT
        ( * )
        FROM
        hsk_upk_upkeep_schedule_areas
        A JOIN hsk_upk_upkeep_schedules B on A.upkeep_schedule_id = B.id
        JOIN hsk_md_area_locations C ON A.area_location_id = C.id
        JOIN hsk_md_areas D ON A.area_id = D.id
        WHERE
        A.status = 4
        $site_filter
        $site_id_in_filter
        $area_location_filter
        $area_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: date = date_trunc( 'day', dd ) :: date )
        ) as count_upkeep_complaint_tunda,


        (SELECT COUNT
        ( * )
        FROM
        hsk_upk_upkeep_schedule_areas
        A JOIN hsk_upk_upkeep_schedules B on A.upkeep_schedule_id = B.id
        JOIN hsk_md_area_locations C ON A.area_location_id = C.id
        JOIN hsk_md_areas D ON A.area_id = D.id
        WHERE
        A.status = 3
        $site_filter
        $site_id_in_filter
        $area_location_filter
        $area_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: date = date_trunc( 'day', dd ) :: date )
        ) as count_upkeep_complaint_approval


        FROM
        generate_series ( to_timestamp(".$date_start.") :: TIMESTAMP, to_timestamp(".$date_end .") :: TIMESTAMP, '1 $type' :: INTERVAL ) dd;";
    }

    private function monthlyQuery (
        $type,
        $site_filter_2,
        $site_id_in_filter_2,
        $site_filter,
        $site_id_in_filter,
        $date_start,
        $date_end,
        $area_location_filter,
        $area_filter,
    ) {
        return "SELECT
        to_char( DATE_TRUNC( 'month', date_trunc( 'day', dd ) :: DATE ), 'Mon YYYY' ) AS MONTH,date_trunc( 'day', dd ) :: date,
        (SELECT COUNT
        ( * )
        FROM
        users A
        join user_roles B on A.id = B.user_id
        join hsk_st_site_housekeepings C on A.id = C.housekeeping_id
        WHERE
        B.role_id = 7
        $site_filter_2
        $site_id_in_filter_2
        AND (deleted_at IS NULL
        OR ( deleted_at IS NOT NULL and to_timestamp(deleted_at) :: date NOT BETWEEN '2022-01-01' :: date AND date_trunc( 'day', dd ) :: date ) )
        AND ( to_timestamp(created_at):: date <= (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::date
        AND date_trunc( 'day', dd ) :: date <= now()::date  ) ) AS count_housekeeping,


        (SELECT COUNT
        ( * )
        FROM
        hsk_upk_upkeep_schedule_areas
        A JOIN hsk_upk_upkeep_schedules B on A.upkeep_schedule_id = B.id
        JOIN hsk_md_area_locations C ON A.area_location_id = C.id
        JOIN hsk_md_areas D ON A.area_id = D.id
        WHERE
        A.status = 5
        $site_filter
        $area_location_filter
        $area_filter
        AND B.upkeep_type_id = 1
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )
        ) as count_upkeep_schedule_done,


        (SELECT COUNT
        ( * )
        FROM
        hsk_upk_upkeep_schedule_areas
        A JOIN hsk_upk_upkeep_schedules B on A.upkeep_schedule_id = B.id
        JOIN hsk_md_area_locations C ON A.area_location_id = C.id
        JOIN hsk_md_areas D ON A.area_id = D.id
        WHERE
        B.upkeep_type_id = 1
        $site_filter
        $site_id_in_filter
        $area_location_filter
        $area_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )
        ) as count_upkeep_schedule,


        (SELECT COUNT
        ( * )
        FROM
        hsk_upk_upkeep_schedule_areas
        A JOIN hsk_upk_upkeep_schedules B on A.upkeep_schedule_id = B.id
        JOIN hsk_md_area_locations C ON A.area_location_id = C.id
        JOIN hsk_md_areas D ON A.area_id = D.id
        WHERE
        A.status = 5
        $site_filter
        $site_id_in_filter
        $area_location_filter
        $area_filter
        AND B.upkeep_type_id = 2
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )
        ) as count_upkeep_complaint_done,


        (SELECT COUNT
        ( * )
        FROM
        hsk_upk_upkeep_schedule_areas
        A JOIN hsk_upk_upkeep_schedules B on A.upkeep_schedule_id = B.id
        JOIN hsk_md_area_locations C ON A.area_location_id = C.id
        JOIN hsk_md_areas D ON A.area_id = D.id
        WHERE
        B.upkeep_type_id = 2
        $site_filter
        $site_id_in_filter
        $area_location_filter
        $area_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )
        ) as count_upkeep_complaint,


        (SELECT COUNT
        ( * )
        FROM
        hsk_upk_upkeep_schedule_areas
        A JOIN hsk_upk_upkeep_schedules B on A.upkeep_schedule_id = B.id
        JOIN hsk_md_area_locations C ON A.area_location_id = C.id
        JOIN hsk_md_areas D ON A.area_id = D.id
        WHERE
        A.status = 4
        $site_filter
        $site_id_in_filter
        $area_location_filter
        $area_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )
        ) as count_upkeep_complaint_tunda,


        (SELECT COUNT
        ( * )
        FROM
        hsk_upk_upkeep_schedule_areas
        A JOIN hsk_upk_upkeep_schedules B on A.upkeep_schedule_id = B.id
        JOIN hsk_md_area_locations C ON A.area_location_id = C.id
        JOIN hsk_md_areas D ON A.area_id = D.id
        WHERE
        A.status = 3
        $site_filter
        $site_id_in_filter
        $area_location_filter
        $area_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )
        ) as count_upkeep_complaint_approval


        FROM
        generate_series ( '".$date_start."' :: TIMESTAMP, '".$date_end ."' :: TIMESTAMP, '1 $type' :: INTERVAL ) dd;";
    }
}
