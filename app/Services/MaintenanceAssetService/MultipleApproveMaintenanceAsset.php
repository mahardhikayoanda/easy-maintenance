<?php
namespace App\Services\MaintenanceAssetService;

use App\Exceptions\CustomException;
use App\Models\MaintenanceAsset;
use App\Models\MaintenanceSchedule;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class MultipleApproveMaintenanceAsset extends DefaultService implements ServiceInterface
{
    public function process($dto){
        $dto = $this->prepare($dto);
        
        $maintenance_schedule = $dto['maintenance_schedule'];
        
        // Update maintenance schedule status to approved
        $maintenance_schedule->status = 5;
        $this->prepareAuditUpdate($maintenance_schedule);
        $maintenance_schedule->save();
        
        // Get all maintenance assets for this schedule
        $maintenance_assets = $maintenance_schedule->maintenanceAsset;
        
        // Update all maintenance assets to approved status
        foreach ($maintenance_assets as $maintenance_asset) {
            $maintenance_asset->maintenance_asset_status_id = 5;
            $maintenance_asset->approved_at = now()->timestamp;
            $maintenance_asset->approved_by = $dto['approved_by'] ?? Auth::user()->id;
            $this->prepareAuditUpdate($maintenance_asset);
            $maintenance_asset->save();
        }

        $this->results['data'] = $maintenance_schedule;
        $this->results['message'] = 'Maintenance schedule and all maintenance assets successfully approved';
    }

    public function prepare($dto) {
        $dto['maintenance_schedule'] = MaintenanceSchedule::where('uuid', $dto['maintenance_schedule_uuid'])->first();
        
        if (!$dto['maintenance_schedule']) {
            throw new CustomException('Maintenance schedule not found', 404);
        }
        
        if ($dto['maintenance_schedule']->status != 3) {
            throw new CustomException('Status maintenance harus dalam approval', 400);
        }
        
        return $dto;
    }

    public function rules($dto) {
        return [
            "maintenance_schedule_uuid" => ['required','uuid', new ExistsUuid('maintenance_schedules')],
            'approved_by' => ['nullable', 'integer', 'exists:users,id']
        ];
    }
}
