<?php

namespace App\Http\Resources\Housekeeping\Upkeep\UpkeepComplaint;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailUpkeepComplaintResource extends JsonResource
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
            'upkeep_complaint_title'=> $this->upkeepScheduleAreas[0]->upkeepScheduleAreaComplaintInformation[0]->problem_note ?? null,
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
                    'complaint_information' => $dt->upkeepScheduleAreaComplaintInformation,
                    'complaint_photo' => $dt->upkeepScheduleAreaComplaintInformation->upkeepScheduleAreaComplaintImages->photo,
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
            
        ];
    }
}
