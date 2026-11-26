<?php
namespace App\Services\MaintenanceAssetService;

use App\Exceptions\CustomException;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Rules\ExistsUuid;

class ApproveOrRejectMaintenanceAsset extends DefaultService implements ServiceInterface
{
    public function process($dto){

        $dto = $this->prepare($dto);
        $input_dto = [
            'maintenance_asset_uuid' => $dto['maintenance_asset_uuid']
        ];
        if ($dto['is_approve']) {
            //approve
            $input_dto['status_id'] = 5;
            $input_dto['approved_by'] = $dto['approved_by'] ?? auth()->user()->id;
        } else {
            // reject
            $input_dto['status_id'] = 4;
            $input_dto['reject_remark'] = $dto['reject_remark'];
            $input_dto['reject_pending'] = true;
            $input_dto['rejected_by'] = auth()->user()->id;
        }
        $maintenance_asset = app('UpdateMaintenanceAssetReport')->execute($input_dto,true);
        $this->results['data'] = $maintenance_asset['data'];
        $this->results['message'] = 'Maintenance asset report approval successfully ' . ($dto['is_approve'] ? 'approved' : 'rejected');

    }

    public function prepare ($dto) {
        $dto['maintenance_asset'] = app('GetMaintenanceAsset')->execute([
            'maintenance_asset_uuid' => $dto['maintenance_asset_uuid']
        ])['data'];

        if ($dto['maintenance_asset']->maintenance_asset_status_id != 3) {
            throw new CustomException('Status maintenance harus dalam approval',400);
        }
        return $dto;
    }

    public function rules ($dto) {
        return [
            "maintenance_asset_uuid" => ['required','uuid', new ExistsUuid('maintenance_assets')],
            'is_approve' => ['required','boolean'],
            'reject_remark' => ['required_if:is_approve,==,false']
        ];
    }
}
