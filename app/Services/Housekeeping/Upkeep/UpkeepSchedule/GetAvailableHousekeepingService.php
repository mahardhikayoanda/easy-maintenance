<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\Housekeeping\Site\SiteHousekeeping;
use App\Models\Site;
use App\Rules\ExistsId;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GetAvailableHousekeepingService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        $dto['role_id_in'] = [8];

        $dto['user_id_in'] = SiteHousekeeping::whereIn('site_id', $dto['site_id_in'])->pluck('housekeeping_id')->toArray();

        if (isset($dto['absent_datetime']) and $dto['absent_datetime'] != '') {
            $user_ids = collect(DB::select(
                "SELECT
                    distinct (housekeeping_id) 
                FROM
                    hsk_atd_attendances 
                WHERE
                    created_at BETWEEN ? 
                    AND ( ? + 86400 )
                    and deleted_at is NULL
                    and type = 'check_in'
                    and housekeeping_id not in 
                    (	
                        SELECT
                            distinct (housekeeping_id) 
                        FROM
                            hsk_atd_attendances 
                        WHERE
                            created_at BETWEEN ? 
                            AND ( ? + 86400 )
                            and deleted_at is NULL
                            and type = 'check_out'
                    )", [$dto['absent_datetime'], $dto['absent_datetime'], $dto['absent_datetime'], $dto['absent_datetime']])
            )->pluck('housekeeping_id')->toArray();
            $dto['user_id_in'] = (isset($dto['user_id_in'])) ? array_intersect($dto['user_id_in'], $user_ids) : $user_ids;
        }

        // if (isset($dto['area_uuid']) and $dto['area_uuid'] != ''){
        //     $area_id = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
        //     $dto['area_housekeeping_id_in'] = [$area_id];
        // }

        if (isset($dto['area_location_uuid']) and $dto['area_location_uuid'] != '') {
            $area_location_id = $this->findIdByUuid(AreaLocation::query(), $dto['area_location_uuid']);
            $dto['area_location_housekeeping_id_in'] = [$area_location_id];
            // $area_location_security_ids = AreaLocationSecurity::where('area_location_id', $dto['area_location_uuid'])->pluck('security_id')->toArray();
            // $dto['user_id_in'] = array_intersect($dto['user_id_in'], $area_location_security_ids);
        }

        $user = app('GetUser')->execute($dto);

        $this->results['message'] = "Housekeeping successfully fetched!";
        $this->results['data'] = $user['data'];
    }

    public function prepare($dto)
    {
        if (Auth::user()->userRole->role_id == 1){
            $dto['site_id_in'] = Site::where('deleted_at', null)->pluck('id')->toArray();
        }

        if (isset($dto['area_location_uuid']) and $dto['area_location_uuid'] != '') {
            $dto['area_location_id'] = $this->findIdByUuid(AreaLocation::query(), $dto['area_location_uuid']);
        }
        
        return $dto;
    }

    public function rules($dto)
    {
        return [
            'site_id_in' => ['nullable', 'array'],
            'site_id_in.*' => ['nullable', new ExistsId(new Site())],
            'absent_datetime' => ['nullable', 'integer']
        ];
    }
}

