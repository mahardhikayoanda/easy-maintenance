<?php

namespace App\Http\Resources\Housekeeping\Upkeep\UpkeepComplaint;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListUpkeepComplaintResource extends JsonResource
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
            'upkeep_complaint_title'=> $this->upkeepScheduleAreas[0]->upkeepScheduleAreaComplaintInformation[0]->problem_note ?? null,
            'upkeep_type' => $this->upkeepType->name,
            'site' => $this->site,
            'upkeep_complaint_area' => $upkeep_schedule_areas,
            'area_location' => $this->upkeepScheduleAreas[0]->areaLocation->name ?? null,
            'datetime' => $this->datetime,
            'start_datetime' => $this->start_datetime,
            'end_datetime' => $this->end_datetime,
            'manager' => $this->manager,
            'location_total' => count($this->upkeepScheduleAreas),
            'status' => [
                'label' => $this->upkeep_status,
                'value' => $this->status
            ],
            'is_verified' => $this->is_verified,
            'is_pending' => $this->is_pending
        ];
    }
}
