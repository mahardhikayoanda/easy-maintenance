<?php
namespace App\Services\MaintenanceScheduleService\MultipleAsset;

use App\Exceptions\CustomException;
use App\Models\MaintenanceAsset;
use App\Models\MaintenanceSchedule;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Rules\ExistsUuid;

class ApproveOrRejectMultipleAssetMaintenanceSchedule extends DefaultService implements ServiceInterface
{
    public function process($dto){

        $dto = $this->prepare($dto);
        
        $maintenance_schedule = $dto['maintenance_schedule'];
        if ($dto['is_approve']) {
            $maintenance_schedule->status = 5;
            $this->prepareAuditUpdate($maintenance_schedule);
            $maintenance_schedule->save();
            
            foreach ($maintenance_schedule->maintenanceAsset as $item){
                $item->maintenance_asset_status_id = 5;
                $item->approved_at = now()->timestamp;
                $item->approved_by = $dto['approved_by'] ?? $dto['manager_id'];
                $this->prepareAuditUpdate($item);
                $item->save();
            }

        } else {
            $maintenance_schedule->status = 4;
            $maintenance_schedule->is_pending = true;
            $this->prepareAuditUpdate($maintenance_schedule);
            $maintenance_schedule->save();

            foreach ($dto['rejected_assets'] as $item){
                // reject
                $input_dto['status_id'] = 4;
                $input_dto['reject_remark'] = $item['reject_remark'];
                $input_dto['reject_pending'] = true;
                $input_dto['rejected_by'] = $dto['manager_id'];
                $input_dto['maintenance_asset_uuid'] = $item['maintenance_asset_uuid'];

                app('UpdateMaintenanceAssetReport')->execute($input_dto, true);
            }
        }

        $this->results['data'] = $maintenance_schedule;
        $this->results['message'] = 'Maintenance schedule report approval successfully ' . ($dto['is_approve'] ? 'approved' : 'rejected');

    }

    public function prepare ($dto) {
        $dto['maintenance_schedule'] = MaintenanceSchedule::where('uuid', $dto['maintenance_schedule_uuid'])->first();
        if ($dto['maintenance_schedule']->status != 3) {
            throw new CustomException('Status maintenance harus dalam approval',400);
        }
        return $dto;
    }

    public function rules ($dto) {
        return [
            "maintenance_schedule_uuid" => ['required','uuid', new ExistsUuid('maintenance_schedules')],
            'is_approve' => ['required','boolean'],
        ];
    }
}
