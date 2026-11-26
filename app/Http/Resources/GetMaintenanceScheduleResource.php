<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetMaintenanceScheduleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return  [
            'maintenance_schedule_uuid' => $this->uuid,
            'maintenance_title' => $this->maintenanceTitle->title ?? null,
            'maintenance_recurrence_type' => $this->maintenanceTitle->maintenanceRecurrenceType->name ?? null,
            'site_name' => $this->site->name,
            'site_address' => $this->site->address,
            'technician' => $this->status == 1 ? 
                $this->technicianWhoInChargeOfMaintenance->map(function ($dt) {
                return [
                    'uuid' => $dt->technician->uuid,
                    'name' => $dt->technician->name,
                    'email' => $dt->technician->email,
                    'phone_number' => $dt->technician->phone_number,
                    'position' => $dt->technician->position,
                ];
            }) : null,
            'site_asset' => $this->maintenanceAsset->map(function ($dt) {
                return [
                    'uuid' => $dt->siteAsset->uuid,
                    'name' => $dt->siteAsset->name,
                    'type' => $dt->siteAsset->asset_type,
                    'asset_location' => $dt->siteAsset->asset_location,
                    'technician' => isset($this->technicianOnAssetMaintenance) ? $this->technicianOnAssetMaintenance->map(function ($dt) {
                        return [
                            'uuid' => $dt->technician->uuid,
                            'name' => $dt->technician->name,
                            'email' => $dt->technician->email,
                            'phone_number' => $dt->technician->phone_number,
                            'position' => $dt->technician->position,
                        ];
                    }) : null,
                    'start_at' => $dt->start_at,
                    'finish_at' => $dt->finish_at,
                    'approved_at' => $dt->approved_at,
                    'rejected_at' => $dt->rejected_at,
                    'approved_by' => $dt->user->name ?? null,
                    'rejected_by' => $dt->user->name ?? null,
                ];
            }),
            'datetime' => $this->datetime,
            'maintenance_status_id' => (int) $this->status,
            'maintenance_status' => $this->maintenance_status,
            'maintenance_type_id' => $this->maintenanceType->id,
            'maintenance_type' => $this->maintenanceType->name,
            'highlight_code' => $this->highlight_code
        ];
    }
}
