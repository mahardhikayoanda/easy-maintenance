<?php

namespace App\Http\Resources\Housekeeping\Upkeep\UpkeepComplaint;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailUpkeepComplaintAreaResource extends JsonResource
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
            'upkeep_schedule_number'=> $this->upkeepSchedule->upkeep_no,
            'area_location' => $this->areaLocation->name,
            'area' => $this->area->name,
            'datetime' => $this->upkeepSchedule->datetime,
            'start_datetime' => $this->start_datetime,
            'end_datetime' => $this->end_datetime,
            'problem_note' => $this->upkeepScheduleAreaComplaintInformation[0]->problem_note,
            'other_information' => $this->upkeepScheduleAreaComplaintInformation[0]->other_information,
            'remark' => $this->remark,
            'pending_remark' => $this->pending_remark,
            'reject_remark' => $this->reject_remark,
            'version' => $this->version,
            'status' => [
                'label' => $this->upkeepSchedule->upkeep_status,
                'value' => $this->upkeepSchedule->status
            ],
            'housekeeping' => $this->housekeepingOnAreaUpkeep->map(function ($item) {
                return [
                    'uuid' => $item->housekeeping->uuid,
                    'name' => $item->housekeeping->name
                ];
            }),
            "activity" => collect($this->upkeepScheduleAreaReports)->map(function ($dt) {
                // return $dt;
                return [
                    'uuid' => $dt->uuid,
                    'name' => $dt->title,
                    'description' => $dt->description,
                    'remark' => $dt->remark,
                    'status_tracker' => $dt->upkeepReportConditions,
                    'version' => $dt->version,
                    'photos' => isset($dt->upkeepScheduleAreaReportImages) ? $dt->upkeepScheduleAreaReportImages->map(function ($item) {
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
