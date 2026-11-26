<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetMaintenanceAssetResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);

        $data['technician'] = $this->technicianOnAssetMaintenance->map(function ($dt) {
            return $dt->technician;
        });

        $data['technician_in_charge'] = $this->technician ?? null;

        $data['maintenance_type'] = $this->maintenanceSchedule->maintenanceType->name;
        $data['maintenance_title_id'] = $this->maintenanceSchedule->maintenanceTitle->id ?? null;
        $data['maintenance_title'] = $this->maintenanceSchedule->maintenanceTitle->title ?? null;
        $data['maintenance_recurrence_type_id'] = $this->maintenanceSchedule->maintenanceTitle->maintenance_recurrence_type_id ?? null;
        $data['maintenance_recurrence_type'] = $this->maintenanceSchedule->maintenanceTitle->maintenanceRecurrenceType->name ?? null;

        return $data;
    }
}
