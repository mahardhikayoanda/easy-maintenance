<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DetailUpkeepScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $data = app('GetUpkeepScheduleService')->execute([
            'upkeep_schedule_uuid' => $dto['upkeep_schedule_uuid'],
            'with' => [
                'upkeepType',
                'upkeepScheduleAreas',
                'housekeepingUpkeepSchedules.housekeeping',
                'upkeepScheduleAreas.housekeeping',
                'upkeepScheduleAreas.area',
                'upkeepScheduleAreas.areaLocation',
                'upkeepScheduleAreas.housekeepingOnAreaUpkeep.housekeeping',
                'upkeepScheduleAreas.upkeepScheduleAreaReports.filledUpkeepReportCondition',
                'upkeepScheduleAreas.upkeepScheduleAreaReports.upkeepScheduleAreaReportImages.photo'
                // 'upkeepScheduleAreas.upkeepScheduleAreaComplaintInformation',
                // 'upkeepScheduleAreas.upkeepScheduleAreaComplaintInformation.upkeepScheduleAreaComplaintImages'
            ]
        ], true)['data'];

        $area_location_ids = $data->upkeepScheduleAreas->pluck('area_location_id')->unique()->toArray();

        $area_locations = AreaLocation::whereIn('id', $area_location_ids)->get()->map(function ($dt) use ($data) {
            $dt['upkeep_schedule_areas'] = $data->upkeepScheduleAreas->where('area_location_id', $dt->id)->values();
            return $dt;
        });

        $data = collect($data)->except(['upkeep_schedule_areas', 'upkeep_title'])->put('upkeep_area_locations', $area_locations);

        $this->results['message'] = 'Detail Upkeep Schedule successfully fetched.';
        $this->results['data'] = $data;

    }   
}
