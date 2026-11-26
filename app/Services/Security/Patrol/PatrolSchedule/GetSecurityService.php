<?php

namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\Security\Patrol\SecurityOnAreaPatrol;
use App\Models\Security\Patrol\SecurityPatrolSchedule;
use App\Models\Security\Site\SiteSecurity;
use App\Models\Site;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GetSecurityService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        $dto['role_id_in'] = [7];
        $dto['user_id_in'] = [];

        if (isset($dto['absent_datetime']) and $dto['absent_datetime'] != '') {
            $user_ids = collect(DB::select(
                "SELECT
                    distinct (security_id) 
                FROM
                    scr_atd_attendances 
                WHERE
                    created_at BETWEEN ? 
                    AND ( ? + 86400 )
                    and deleted_at is NULL
                    and type = 'check_in'
                    and security_id not in 
                    (	
                        SELECT
                            distinct (security_id) 
                        FROM
                            scr_atd_attendances 
                        WHERE
                            created_at BETWEEN ? 
                            AND ( ? + 86400 )
                            and deleted_at is NULL
                            and type = 'check_out'
                    )", [$dto['absent_datetime'], $dto['absent_datetime'], $dto['absent_datetime'], $dto['absent_datetime']])
            )->pluck('security_id')->toArray();
            $user_id_in = (isset($dto['user_id_in'])) ? array_intersect($dto['user_id_in'], $user_ids) : $user_ids;
            $dto['user_id_in'] = $this->filterUserIdIn($dto['user_id_in'], $user_id_in);
        }

        if (isset($dto['site_id_in']) and count($dto['site_id_in']) != 0) {
            $user_id_in = SiteSecurity::whereIn('site_id', $dto['site_id_in'])->pluck('security_id')->toArray();
            $dto['user_id_in'] = $this->filterUserIdIn($dto['user_id_in'], $user_id_in);
        }

        if (isset($dto['patrol_schedule_uuid']) and $dto['patrol_schedule_uuid'] != '') {
            $user_id_in = SecurityPatrolSchedule::where('patrol_schedule_id', $this->findIdByUuid(SecurityPatrolSchedule::query(), $dto['patrol_schedule_uuid']))
            ->pluck('security_id')
            ->toArray();
            $dto['user_id_in'] = $this->filterUserIdIn($dto['user_id_in'], $user_id_in);
        }

        if (isset($dto['patrol_schedule_area_uuid']) and $dto['patrol_schedule_area_uuid'] != '') {
            $user_id_in = SecurityOnAreaPatrol::where('patrol_schedule_area_id', $this->findIdByUuid(PatrolScheduleArea::query(), $dto['patrol_schedule_area_uuid']))
            ->pluck('security_id')
            ->toArray();
            $dto['user_id_in'] = $this->filterUserIdIn($dto['user_id_in'], $user_id_in);
        }

        $user = app('GetUser')->execute($dto);

        $this->results['message'] = "Security susccessfully fetched!";
        $this->results['data'] = $user['data'];
    }

    public function prepare($dto)
    {
        if (Auth::user()->userRole->role_id == 1){
            $dto['site_id_in'] = Site::where('deleted_at', null)->pluck('id')->toArray();
        }
        
        return $dto;
    }

    public function filterUserIdIn(array $arr_1, array $arr_2)
    {
        if ($arr_1 !== []){
            return array_intersect($arr_1, $arr_2);
        } else {
            return $arr_2;
        }
    }

    public function rules($dto)
    {
        return [
            'site_id_in' => ['nullable', 'array'],
            'site_id_in.*' => ['nullable', new ExistsId(new Site())],
            'patrol_schedule_uuid' => ['nullable', 'uuid', new ExistsUuid(new PatrolSchedule())],
            'patrol_schedule_area_uuid' => ['nullable','uuid', new ExistsUuid(new PatrolScheduleArea())],
            'absent_datetime' => ['nullable', 'integer']
        ];
    }
}
