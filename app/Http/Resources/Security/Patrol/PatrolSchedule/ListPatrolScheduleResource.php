<?php

namespace App\Http\Resources\Security\Patrol\PatrolSchedule;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListPatrolScheduleResource extends JsonResource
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
            'patrol_title' => isset($this->patrolTitle) ? $this->patrolTitle->title : null,
            'patrol_type' => isset($this->patrolType) ? $this->patrolType->name : null,
            'site' => $this->site,
            'manager' => $this->manager,
            'location_total' => count($this->patrolScheduleAreas),
            'patrol_schedule_area' => $patrol_schedule_areas,
            'datetime' => $this->datetime,
            'start_datetime' => $this->start_datetime,
            'end_datetime' => $this->end_datetime,
            'status' => $this->patrol_status_detail,
            'is_verified' => $this->is_verified,
            'is_pending' => $this->is_pending,
            'reject_remark' => $this->reject_remark,
            'approved_at' => $this->approved_at,
            'rejected_at' => $this->rejected_at,
            'approved_by' => $this->approved_by,
            'rejected_by' => $this->rejected_by,
            'version' => $this->version,
        ];
    }
}
