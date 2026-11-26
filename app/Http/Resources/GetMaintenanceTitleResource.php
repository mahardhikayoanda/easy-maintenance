<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetMaintenanceTitleResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'maintenance_recurrence_type' => $this->maintenanceRecurrenceType->name,
            'weekly_recurrence_type' => isset($this->weekly_recurrence_type) ? $this->weekly_recurrence_type->label() : null,
            'site_name' => $this->site_name,
            'site_address' => $this->site_address,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'time' => $this->time,
        ];

        
    }
}
