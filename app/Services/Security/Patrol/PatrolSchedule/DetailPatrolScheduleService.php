<?php

namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Models\Security\MasterData\AreaLocation;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DetailPatrolScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $data = app('GetPatrolScheduleService')->execute([
            'patrol_schedule_uuid' => $dto['patrol_schedule_uuid'],
            'with' => [
                'patrolTitle',
                'patrolType',
                'securityPatrolSchedules.security',
                'patrolScheduleAreas',
                'patrolScheduleAreas.security',
                'patrolScheduleAreas.area',
                'patrolScheduleAreas.areaLocation',
                'patrolScheduleAreas.securityOnAreaPatrol.security',
                'patrolScheduleAreas.patrolScheduleAreaReports.filledPatrolReportCondition',
                'patrolScheduleAreas.patrolScheduleAreaReports.patrolScheduleAreaReportImages.photo'
                // 'patrolScheduleAreas.patrolScheduleAreaComplaintInformation',
                // 'patrolScheduleAreas.patrolScheduleAreaComplaintInformation.patrolScheduleAreaComplaintImages'
            ]
        ], true)['data'];

        $area_location_ids = $data->patrolScheduleAreas->pluck('area_location_id')->unique()->toArray();

        $area_locations = AreaLocation::whereIn('id', $area_location_ids)->get()->map(function ($dt) use ($data) {
            $dt['patrol_schedule_areas'] = $data->patrolScheduleAreas->where('area_location_id', $dt->id)->values();
            return $dt;
        });

        $data = collect($data)->except(['patrol_schedule_areas', 'patrol_title'])->put('patrol_area_locations', $area_locations);

        $this->results['message'] = 'Detail Patrol Schedule successfully fetched.';
        $this->results['data'] = $data;

    }   
}
