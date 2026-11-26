<?php

namespace App\Http\Resources\Housekeeping\Upkeep\UpkeepSchedule;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListUpkeepScheduleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        isset($this->upkeepScheduleAreas)
        ? $upkeep_schedule_areas = $this->upkeepScheduleAreas->map(function ($dt) {
            return $dt->area->name;
        }) : $upkeep_schedule_areas = null;

        return [
            'uuid' => $this->uuid,
            'upkeep_schedule_number'=> $this->upkeep_no,
            'upkeep_title' => $this->upkeepTitle->title,
            'upkeep_type' => $this->upkeepType->name,
            'site' => $this->site,
            'manager' => $this->manager,
            'location_total' => count($this->upkeepScheduleAreas),
            'upkeep_schedule_area' => $upkeep_schedule_areas,
            'datetime' => $this->datetime,
            'start_datetime' => $this->start_datetime,
            'end_datetime' => $this->end_datetime,
            'status' => $this->upkeep_status_detail,
            'is_verified' => $this->is_verified,
            'is_pending' => $this->is_pending,
            'version' => $this->version
        ];
    }
}
