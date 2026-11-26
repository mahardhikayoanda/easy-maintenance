<?php

namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ListSecurityAttendanceTodayService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        
        $data = DB::select($this->query($dto['start_datetime'], $dto['end_datetime'], $dto['site_id_in_string']));

        $this->results['message'] = 'List Security Attendance Today successfully fetched.';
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
            atd.created_at AS check_in,
        CASE
                
                WHEN atd.created_at IS NOT NULL THEN
                1 ELSE 0 
            END AS is_check_in 
        FROM
            users u
            JOIN user_roles ur ON ur.user_id = u.
            ID JOIN scr_st_site_securities ss ON ss.security_id = u.
            ID LEFT JOIN LATERAL (
            SELECT
                atd_inner.created_at 
            FROM
                scr_atd_attendances atd_inner 
            WHERE
                atd_inner.security_id = u.ID 
                AND atd_inner.created_at BETWEEN $start_datetime
                AND $end_datetime
                AND atd_inner.TYPE = 'check_in' 
            ORDER BY
                atd_inner.created_at DESC 
                LIMIT 1 
            ) atd ON TRUE 
        WHERE
            ur.role_id = 7 
            AND u.deleted_at IS NULL 
            AND ss.site_id IN ($site_id_in_string) 
        ORDER BY
            is_check_in DESC,
            u.NAME ASC";

        return $query;
    }
}
