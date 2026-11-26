<?php

namespace App\Services\Security\Patrol\PatrolComplaint;

use App\Models\Security\MasterData\AreaLocation;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DetailPatrolComplaintService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $data = app('GetPatrolScheduleService')->execute([
            'patrol_schedule_uuid' => $dto['patrol_schedule_uuid'],
            'with' => [
                'patrolType',
                'patrolScheduleAreas',
                'patrolScheduleAreas.area',
                'patrolScheduleAreas.areaLocation',
                'patrolScheduleAreas.securityOnAreaPatrol.security',
                'patrolScheduleAreas.patrolScheduleAreaReports.filledPatrolReportCondition',
                'patrolScheduleAreas.patrolScheduleAreaComplaintInformation',
                'patrolScheduleAreas.patrolScheduleAreaComplaintInformation.patrolScheduleAreaComplaintImages'
            ]
        ], true)['data'];

        $area_location_ids = $data->patrolScheduleAreas->pluck('area_location_id')->unique()->toArray();

        $area_locations = AreaLocation::whereIn('id', $area_location_ids)->get()->map(function ($dt) use ($data) {
            $dt['patrol_schedule_areas'] = $data->patrolScheduleAreas->where('area_location_id', $dt->id)->values();
            return $dt;
        });

        $data = collect($data)->except('patrol_schedule_areas')->put('patrol_area_locations', $area_locations);

        $this->results['message'] = 'Detail Patrol Complaint successfully fetched.';
        $this->results['data'] = $data;

    }   
}
