<?php

namespace App\Http\Resources\Security\Patrol\PatrolComplaint;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListPatrolComplaintResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        isset($this->patrolScheduleAreas)
        ? $patrol_schedule_areas = $this->patrolScheduleAreas->map(function ($dt) {
            return $dt->area->name;
        }) : $patrol_schedule_areas = null;

        return [
            'uuid' => $this->uuid,
            'patrol_schedule_number'=> $this->patrol_no,
            'patrol_complaint_title'=> $this->patrolScheduleAreas[0]->patrolScheduleAreaComplaintInformation[0]->problem_note ?? null,
            'patrol_type' => $this->patrolType->name,
            'site' => $this->site,
            'patrol_complaint_area' => $patrol_schedule_areas,
            'area_location' => $this->patrolScheduleAreas[0]->areaLocation->name ?? null,
            'datetime' => $this->datetime,
            'start_datetime' => $this->start_datetime,
            'end_datetime' => $this->end_datetime,
            'manager' => $this->manager,
            'location_total' => count($this->patrolScheduleAreas),
            'status' => [
                'label' => $this->patrol_status,
                'value' => $this->status
            ],
            'is_verified' => $this->is_verified,
            'is_pending' => $this->is_pending
        ];
    }
}
