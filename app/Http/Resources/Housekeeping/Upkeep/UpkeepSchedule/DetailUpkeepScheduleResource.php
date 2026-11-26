<?php

namespace App\Http\Resources\Housekeeping\Upkeep\UpkeepSchedule;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailUpkeepScheduleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'upkeep_schedule_number'=> $this->upkeep_no,
            'upkeep_title' => $this->upkeepTitle->title,
            'upkeep_type' => $this->upkeepType->name,
            'site' => $this->site,
            'manager' => $this->manager,
            'datetime' => $this->datetime,
            'start_datetime' => $this->start_datetime,
            'end_datetime' => $this->end_datetime,
            'status' => [
                'label' => $this->upkeep_status,
                'value' => $this->status
            ],
            "upkeep_areas" => collect($this->upkeepScheduleAreas)->map(function ($dt) {
                return [
                    'upkeep_schedule_area_uuid' => $dt->uuid,
                    'area_location' => $dt->areaLocation,
                    'area' => $dt->area,
                    'housekeeping' => $dt->housekeepingOnAreaUpkeep->map(function ($item) {
                        return [
                            'uuid' => $item->housekeeping->uuid,
                            'name' => $item->housekeeping->name
                        ];
                    }),
                    'status_tracker' => collect($dt->upkeepScheduleAreaReports)->map(function ($dt) {
                        return [
                            'status' => $dt->filledUpkeepReportCondition
                        ];
                    })

                ];
            }),
            'version' => $this->version
            
        ];
    }
}
