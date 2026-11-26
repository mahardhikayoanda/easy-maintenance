<?php

namespace App\Services\MaintenanceScheduleService;

use App\Models\Site;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ListTechnicianAttendanceTodayService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        
        $data = DB::select($this->query($dto['start_datetime'], $dto['end_datetime'], $dto['site_id_in_string']));

        $this->results['message'] = 'List Technician Attendance Today successfully fetched.';
        $this->results['data'] = $data;
    }

    private function prepare ($dto)
    {
        $dto['start_datetime'] = Carbon::now()->startOfDay()->timestamp;
        $dto['end_datetime'] = $dto['start_datetime'] + 86400;

        if (isset($dto['site_id_in'])){
            $dto['site_id_in_string'] = implode(',',$dto['site_id_in']);
        } else if ($dto['site_uuid'])  {
            $site = Site::where('uuid', $dto['site_uuid'])->first();
            $dto['site_id_in_string'] = strval($site->id);
        } else {
            $dto['site_id_in_string'] = implode(',', auth()->user()->arrayOfSiteAccess());
        }

        return $dto;
    }

    private function query ($start_datetime, $end_datetime, $site_id_in_string) 
    {   
        $query = "SELECT
            u.NAME,
            u.phone_number,
            atd.absent_in AS check_in,
        CASE
                
                WHEN atd.absent_in IS NOT NULL THEN
                1 ELSE 0 
            END AS is_check_in 
        FROM
            users u
            JOIN user_roles ur ON ur.user_id = u.
            ID JOIN technician_is_in_charge_of_sites tiicos ON tiicos.technician_id = u.
            ID LEFT JOIN LATERAL (
            SELECT
                atd_inner.absent_in 
            FROM
                attendances atd_inner 
            WHERE
                atd_inner.user_id = u.ID 
                AND atd_inner.absent_in BETWEEN $start_datetime 
                AND $end_datetime 
            ORDER BY
                atd_inner.created_at DESC 
                LIMIT 1 
            ) atd ON TRUE 
        WHERE
            ur.role_id = 2 
            AND u.deleted_at IS NULL 
            AND tiicos.site_id IN ( $site_id_in_string ) 
        ORDER BY
            is_check_in DESC,
            u.NAME ASC";

        return $query;
    }
}
