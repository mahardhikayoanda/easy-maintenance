<?php
namespace App\Services\ReportService;

use App\Models\AssetCategory;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Site;
use App\Models\TechnicianAssetCategory;

class TeknisiPerMAintenanceSelesaiChart extends DefaultService implements ServiceInterface {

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
        $asset_category_filter = '';
        if (isset($input_dto['asset_category_uuid'])) {
            $asset_category_id = $this->findIdByUuid(AssetCategory::query(), $input_dto['asset_category_uuid']);
            $asset_category_filter = ' and C.asset_category_id = '. $asset_category_id;
        }
        $technician_asset_category_filter = '';
        if (isset($input_dto['asset_category_uuid'])) {
            $asset_category_id = $this->findIdByUuid(AssetCategory::query(), $input_dto['asset_category_uuid']);
            $data = implode(',', TechnicianAssetCategory::where('asset_category_id', $asset_category_id)->pluck('technician_id')->toArray());
            $data = ($data != '') ? $data : '0';
            $technician_asset_category_filter = ' and C.technician_id in ('.$data.')';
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
                $asset_category_filter,
                $technician_asset_category_filter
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
                $asset_category_filter,
                $technician_asset_category_filter
            );
        }

        $this->results['data'] = $result = collect(DB::select($query));

        $this->results['data'] = [ 'categories' => $result->pluck('date_trunc')->transform(function ($dt) use ($param) {
            if (isset($param['filter_type']) and $param['filter_type'] == 'year') return Carbon::parse($dt)->format('Y');
            else if (isset($param['filter_type']) and $param['filter_type'] == 'day') return Carbon::parse($dt)->format('d/M/Y');
            else return Carbon::parse($dt)->format('M/y');
            return $dt;
        }),
        'series' => [
            [
                "name" => "Teknisi",
                "data" => $result->pluck('count_technician')
            ],
            [
                "name" => "Maintenance Terjadwal Selesai",
                "data" => $result->pluck('count_maintenance_schedule_done')
            ],
            [
                "name" => "Maintenance Terjadwal",
                "data" => $result->pluck('count_maintenance_schedule')
            ],
            [
                "name" => "Maintenance Komplain Selesai",
                "data" => $result->pluck('count_maintenance_complaint_done')
            ],
            [
                "name" => "Maintenance Komplain",
                "data" => $result->pluck('count_maintenance_complaint')
            ],
            [
                "name" => "Maintenance Tunda",
                "data" => $result->pluck('count_maintenance_complaint_tunda')
            ],
            [
                "name" => "Maintenance Approval",
                "data" => $result->pluck('count_maintenance_complaint_approval')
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
        $asset_category_filter,
        $technician_asset_category_filter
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
        join technician_is_in_charge_of_sites C on A.id = C.technician_id
        WHERE
        B.role_id = 2
        $site_filter_2
        $site_id_in_filter_2
        $technician_asset_category_filter
        AND (deleted_at IS NULL
        OR ( deleted_at IS NOT NULL and to_timestamp(deleted_at) :: date NOT BETWEEN '2022-01-01' :: date AND date_trunc( 'day', dd ) :: date ) )
        AND ( to_timestamp(created_at):: date <= date_trunc( 'day', dd ) :: date
        AND date_trunc( 'day', dd ) :: date <= now()::date  ) ) AS count_technician,
        (SELECT COUNT
        ( * )
        FROM
        maintenance_assets
        A JOIN maintenance_schedules B on A.maintenance_schedule_id = B.id
        JOIN site_assets C ON A.site_asset_id = C.id
        WHERE
        A.maintenance_asset_status_id = 5
        $site_filter
        $site_id_in_filter
        $asset_category_filter
        AND B.maintenance_type_id = 1
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: date = date_trunc( 'day', dd ) :: date )
        ) as count_maintenance_schedule_done,
        (SELECT COUNT
        ( * )
        FROM
        maintenance_assets
        A JOIN maintenance_schedules B on A.maintenance_schedule_id = B.id
        JOIN site_assets C ON A.site_asset_id = C.id
        WHERE
        B.maintenance_type_id = 1
        $site_filter
        $site_id_in_filter
        $asset_category_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: date = date_trunc( 'day', dd ) :: date )
        ) as count_maintenance_schedule,
        (SELECT COUNT
        ( * )
        FROM
        maintenance_assets
        A JOIN maintenance_schedules B on A.maintenance_schedule_id = B.id
        JOIN site_assets C ON  A.site_asset_id = C.id
        WHERE
        A.maintenance_asset_status_id = 5
        $site_filter
        $site_id_in_filter
        $asset_category_filter
        AND B.maintenance_type_id = 2
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: date = date_trunc( 'day', dd ) :: date )
        ) as count_maintenance_complaint_done,
        (SELECT COUNT
        ( * )
        FROM
        maintenance_assets
        A JOIN maintenance_schedules B on A.maintenance_schedule_id = B.id
        JOIN site_assets C ON  A.site_asset_id = C.id
        WHERE
        B.maintenance_type_id = 2
        $site_filter
        $site_id_in_filter
        $asset_category_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: date = date_trunc( 'day', dd ) :: date )
        ) as count_maintenance_complaint,
        (SELECT COUNT
        ( * )
        FROM
        maintenance_assets
        A JOIN maintenance_schedules B on A.maintenance_schedule_id = B.id
        JOIN site_assets C ON  A.site_asset_id = C.id
        WHERE
        A.maintenance_asset_status_id = 4
        $site_filter
        $site_id_in_filter
        $asset_category_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: date = date_trunc( 'day', dd ) :: date )
        ) as count_maintenance_complaint_tunda,
        (SELECT COUNT
        ( * )
        FROM
        maintenance_assets
        A JOIN maintenance_schedules B on A.maintenance_schedule_id = B.id
        JOIN site_assets C ON  A.site_asset_id = C.id
        WHERE
        A.maintenance_asset_status_id = 3
        $site_filter
        $site_id_in_filter
        $asset_category_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: date = date_trunc( 'day', dd ) :: date )
        ) as count_maintenance_complaint_approval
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
        $asset_category_filter,
        $technician_asset_category_filter
    ) {
        return "SELECT
        to_char( DATE_TRUNC( 'month', date_trunc( 'day', dd ) :: DATE ), 'Mon YYYY' ) AS MONTH,date_trunc( 'day', dd ) :: date,
        (SELECT COUNT
        ( * )
        FROM
        users A
        join user_roles B on A.id = B.user_id
        join technician_is_in_charge_of_sites C on A.id = C.technician_id
        WHERE
        B.role_id = 2
        $site_filter_2
        $site_id_in_filter_2
        $technician_asset_category_filter
        AND (deleted_at IS NULL
        OR ( deleted_at IS NOT NULL and to_timestamp(deleted_at) :: date NOT BETWEEN '2022-01-01' :: date AND date_trunc( 'day', dd ) :: date ) )
        AND ( to_timestamp(created_at):: date <= (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::date
        AND date_trunc( 'day', dd ) :: date <= now()::date  ) ) AS count_technician,
        (SELECT COUNT
        ( * )
        FROM
        maintenance_assets
        A JOIN maintenance_schedules B on A.maintenance_schedule_id = B.id
        JOIN site_assets C ON A.site_asset_id = C.id
        WHERE
        A.maintenance_asset_status_id = 5
        $site_filter
        $site_id_in_filter
        $asset_category_filter
        AND B.maintenance_type_id = 1
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )
        ) as count_maintenance_schedule_done,
        (SELECT COUNT
        ( * )
        FROM
        maintenance_assets
        A JOIN maintenance_schedules B on A.maintenance_schedule_id = B.id
        JOIN site_assets C ON A.site_asset_id = C.id
        WHERE
        B.maintenance_type_id = 1
        $site_filter
        $site_id_in_filter
        $asset_category_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )
        ) as count_maintenance_schedule,
        (SELECT COUNT
        ( * )
        FROM
        maintenance_assets
        A JOIN maintenance_schedules B on A.maintenance_schedule_id = B.id
        JOIN site_assets C ON A.site_asset_id = C.id
        WHERE
        A.maintenance_asset_status_id = 5
        $site_filter
        $site_id_in_filter
        $asset_category_filter
        AND B.maintenance_type_id = 2
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )
        ) as count_maintenance_complaint_done,
        (SELECT COUNT
        ( * )
        FROM
        maintenance_assets
        A JOIN maintenance_schedules B on A.maintenance_schedule_id = B.id
        JOIN site_assets C ON A.site_asset_id = C.id
        WHERE
        B.maintenance_type_id = 2
        $site_filter
        $site_id_in_filter
        $asset_category_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )
        ) as count_maintenance_complaint,
        (SELECT COUNT
        ( * )
        FROM
        maintenance_assets
        A JOIN maintenance_schedules B on A.maintenance_schedule_id = B.id
        JOIN site_assets C ON A.site_asset_id = C.id
        WHERE
        A.maintenance_asset_status_id = 4
        $site_filter
        $site_id_in_filter
        $asset_category_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )
        ) as count_maintenance_complaint_tunda,
        (SELECT COUNT
        ( * )
        FROM
        maintenance_assets
        A JOIN maintenance_schedules B on A.maintenance_schedule_id = B.id
        JOIN site_assets C ON A.site_asset_id = C.id
        WHERE
        A.maintenance_asset_status_id = 3
        $site_filter
        $site_id_in_filter
        $asset_category_filter
        AND A.deleted_at IS NULL
        AND B.deleted_at IS NULL
        AND ( to_timestamp(datetime) :: TIMESTAMP BETWEEN date_trunc( 'day', dd ) :: TIMESTAMP AND (date_trunc('month', date_trunc( 'day', dd ) :: TIMESTAMP) + interval '1 $type' - interval '1 day')::TIMESTAMP )
        ) as count_maintenance_complaint_approval
        FROM
        generate_series ( '".$date_start."' :: TIMESTAMP, '".$date_end ."' :: TIMESTAMP, '1 $type' :: INTERVAL ) dd;";
    }
}
