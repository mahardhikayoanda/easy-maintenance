<?php

namespace App\Http\Resources\Security\Patrol\PatrolComplaint;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailPatrolComplaintAreaResource extends JsonResource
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
            'patrol_schedule_number'=> $this->patrolSchedule->patrol_no,
            'area_location' => $this->areaLocation->name,
            'area' => $this->area->name,
            'datetime' => $this->patrolSchedule->datetime,
            'start_datetime' => $this->start_datetime,
            'end_datetime' => $this->end_datetime,
            'problem_note' => $this->patrolScheduleAreaComplaintInformation[0]->problem_note,
            'other_information' => $this->patrolScheduleAreaComplaintInformation[0]->other_information,
            'remark' => $this->remark,
            'pending_remark' => $this->pending_remark,
            'reject_remark' => $this->reject_remark,
            'version' => $this->version,
            'status' => [
                'label' => $this->patrolSchedule->patrol_status,
                'value' => $this->patrolSchedule->status
            ],
            'security' => $this->securityOnAreaPatrol->map(function ($item) {
                return [
                    'uuid' => $item->security->uuid,
                    'name' => $item->security->name
                ];
            }),
            "activity" => collect($this->patrolScheduleAreaReports)->map(function ($dt) {
                // return $dt;
                return [
                    'uuid' => $dt->uuid,
                    'name' => $dt->title,
                    'description' => $dt->description,
                    'remark' => $dt->remark,
                    'status_tracker' => $dt->patrolReportConditions,
                    'version' => $dt->version,
                    'photos' => isset($dt->patrolScheduleAreaReportImages) ? $dt->patrolScheduleAreaReportImages->map(function ($item) {
                        return [
                            'uuid' => $item->photo->uuid,
                            'url' => $item->photo->url
                        ];
                    }) : null,
                ];
            }),
        ];
    }
}
