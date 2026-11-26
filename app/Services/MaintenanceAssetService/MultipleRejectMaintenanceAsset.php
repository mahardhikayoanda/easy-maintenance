<?php
namespace App\Services\MaintenanceAssetService;

use App\Exceptions\CustomException;
use App\Models\MaintenanceAsset;
use App\Models\MaintenanceSchedule;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class MultipleRejectMaintenanceAsset extends DefaultService implements ServiceInterface
{
    public function process($dto){
        $dto = $this->prepare($dto);
        
        $maintenance_schedule = $dto['maintenance_schedule'];
        $rejected_assets = $dto['rejected_assets'];
        
        // Update maintenance schedule status to pending if all assets are rejected
        $total_assets = $maintenance_schedule->maintenanceAsset->count();
        if ($total_assets === count($rejected_assets)) {
            $maintenance_schedule->status = 4; // Pending status
            $maintenance_schedule->is_pending = true;
            $this->prepareAuditUpdate($maintenance_schedule);
            $maintenance_schedule->save();
        }
        
        // Reject selected maintenance assets
        foreach ($rejected_assets as $rejected_asset) {
            $maintenance_asset = MaintenanceAsset::where('uuid', $rejected_asset['maintenance_asset_uuid'])->first();
            
            if ($maintenance_asset) {
                $input_dto = [
                    'maintenance_asset_uuid' => $rejected_asset['maintenance_asset_uuid'],
                    'status_id' => 4, // Rejected status
                    'reject_remark' => $rejected_asset['reject_remark'],
                    'reject_pending' => true,
                    'rejected_by' => Auth::user()->id
                ];
                
                app('UpdateMaintenanceAssetReport')->execute($input_dto, true);
            }
        }

        $this->results['data'] = $maintenance_schedule;
        $this->results['message'] = 'Selected maintenance assets successfully rejected';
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
            'rejected_assets' => ['required', 'array', 'min:1'],
            'rejected_assets.*.maintenance_asset_uuid' => ['required', 'uuid', new ExistsUuid('maintenance_assets')],
            'rejected_assets.*.reject_remark' => ['required', 'string', 'min:1']
        ];
    }
}
