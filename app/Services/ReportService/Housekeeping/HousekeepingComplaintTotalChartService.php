<?php
namespace App\Services\ReportService\Housekeeping;

use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\Site;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HousekeepingComplaintTotalChartService extends DefaultService implements ServiceInterface {

    public function process ($input_dto) {
        $param = $input_dto;
        $type = $param['filter_type'] ;

        $date_start = (isset($param['filter_type']) and $param['filter_type'] == 'year') ? "2022-01-01" : $input_dto['year']."-01-01";
        $date_end = $input_dto['year']."-12-31";
        $type = $param['filter_type'] ;

        $site_filter = '';
        if (isset($input_dto['site_uuid'])) {
            $site_id = $this->findIdByUuid(Site::query(), $input_dto['site_uuid']);
            $site_filter = ' and A.site_id = '. $site_id;
        }

        $site_id_in_filter = '';
        if (isset($input_dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $str = implode (", ", $input_dto['site_id_in']);
            $site_id_in_filter = ' and A.site_id in ('. $str.')';
        }

        $area_location_filter = '';
        if (isset($input_dto['area_location_uuid'])) {
            $area_location_id = $this->findIdByUuid(AreaLocation::query(), $input_dto['area_location_uuid']);
            $area_location_filter = ' and B.area_location_id = '. $area_location_id;
        }
        $area_filter = '';
        if (isset($input_dto['area_uuid'])) {
            $area_id = $this->findIdByUuid(Area::query(), $input_dto['area_uuid']);
            $area_filter = ' and B.area_id = '. $area_id;
        }

        if ($param['filter_type'] == 'day') {
            [$date_start, $date_end ] = explode(' to ', $param['date_range']);
            $date_start = $date_start;
            $date_end = $date_end ?? $date_start;
            $query = $this->dailyQuery(
                $type,
                $site_filter,
                $site_id_in_filter,
                $area_location_filter,
                $area_filter,
                $date_start,
                $date_end
            );
        }else {
            $date_start = (isset($param['filter_type']) and $param['filter_type'] == 'year') ? "2022-01-01" : $input_dto['year']."-01-01";
            $date_end = $input_dto['year']."-12-31";
            $query = $this->monthlyQuery(
                $type,
                $site_filter,
                $site_id_in_filter,
                $area_location_filter,
                $area_filter,
                $date_start,
                $date_end
            );
        }
        $result = collect(DB::select($query));

        $this->results['data'] = [ 
            'categories' => $result->pluck('date_trunc')->transform(function ($dt) use ($param) {
                if (isset($param['filter_type']) and $param['filter_type'] == 'year') return Carbon::parse($dt)->format('Y');
                else if (isset($param['filter_type']) and $param['filter_type'] == 'day') return Carbon::parse($dt)->format('d/M/Y');
                else return Carbon::parse($dt)->format('M/y');
                return $dt;
            }),
            'series' => [[
                "name" => "Total Komplain",
                "data" => $result->pluck('count_total_komplain')
            ]]
        ];

    }

    private function dailyQuery (
        $type,
        $site_filter,
        $site_id_in_filter,
        $area_location_filter,
        $area_filter,
        $date_start,
        $date_end
    ) {
        $date_start+=86400;
        $date_end+=86400;
        return "SELECT
        to_char( DATE_TRUNC( 'month', date_trunc( 'day', dd ) :: DATE ), 'Mon YYYY' ) AS MONTH ,date_trunc( 'day', dd ) :: date,
        (select count(*) from hsk_upk_upkeep_schedules A join hsk_upk_upkeep_schedule_areas B on A.id = B.upkeep_schedule_id where A.deleted_at is null $site_filter $site_id_in_filter $area_location_filter $area_filter and A.upkeep_type_id = 2 and ( to_timestamp(A.datetime) :: date = date_trunc( 'day', dd ) :: date )) as count_total_komplain
        FROM
        generate_series ( to_timestamp($date_start) :: TIMESTAMP, to_timestamp($date_end) :: TIMESTAMP, '1 $type' :: INTERVAL ) dd";
    }

    private function monthlyQuery (
        $type,
        $site_filter,
        $site_id_in_filter,
        $area_location_filter,
        $area_filter,
        $date_start,
        $date_end
    ) {
        return "SELECT
        to_char( DATE_TRUNC( 'month', date_trunc( 'day', dd ) :: DATE ), 'Mon YYYY' ) AS MONTH ,date_trunc( 'day', dd ) :: date,
        (select count(*) from hsk_upk_upkeep_schedules A join hsk_upk_upkeep_schedule_areas B on A.id = B.upkeep_schedule_id  where A.deleted_at is null $site_filter $site_id_in_filter $area_location_filter $area_filter and A.upkeep_type_id = 2 and ( to_timestamp(A.datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )) as count_total_komplain
        FROM
        generate_series ( '$date_start' :: TIMESTAMP, '$date_end' :: TIMESTAMP, '1 $type' :: INTERVAL ) dd";
    }
}
