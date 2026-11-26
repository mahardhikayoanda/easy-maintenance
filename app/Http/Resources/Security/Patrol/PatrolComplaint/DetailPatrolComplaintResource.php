<?php

namespace App\Http\Resources\Security\Patrol\PatrolComplaint;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailPatrolComplaintResource extends JsonResource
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
            'patrol_complaint_title'=> $this->patrolScheduleAreas[0]->patrolScheduleAreaComplaintInformation[0]->problem_note ?? null,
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
                    'complaint_information' => $dt->patrolScheduleAreaComplaintInformation,
                    'complaint_photo' => $dt->patrolScheduleAreaComplaintInformation->patrolScheduleAreaComplaintImages->photo,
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
            
        ];
    }
}
