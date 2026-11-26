<?php

namespace App\Http\Resources\Security\Patrol\PatrolSchedule;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailPatrolScheduleResource extends JsonResource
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
            'patrol_schedule_number'=> $this->patrol_no,
            'patrol_title' => $this->patrolTitle->title,
            'patrol_type' => $this->patrolType->name,
            'site' => $this->site,
            'manager' => $this->manager,
            'datetime' => $this->datetime,
            'start_datetime' => $this->start_datetime,
            'end_datetime' => $this->end_datetime,
            'status' => [
                'label' => $this->patrol_status,
                'value' => $this->status
            ],
            "patrol_areas" => collect($this->patrolScheduleAreas)->map(function ($dt) {
                return [
                    'patrol_schedule_area_uuid' => $dt->uuid,
                    'area_location' => $dt->areaLocation,
                    'area' => $dt->area,
                    'security' => $dt->securityOnAreaPatrol->map(function ($item) {
                        return [
                            'uuid' => $item->security->uuid,
                            'name' => $item->security->name
                        ];
                    }),
                    'status_tracker' => collect($dt->patrolScheduleAreaReports)->map(function ($dt) {
                        return [
                            'status' => $dt->filledPatrolReportCondition
                        ];
                    })

                ];
            }),
            'version' => $this->version
            
        ];
    }
}
