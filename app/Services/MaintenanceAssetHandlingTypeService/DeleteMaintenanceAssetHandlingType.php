<?php
namespace App\Services\MaintenanceAssetHandlingTypeService;

use App\Models\MaintenanceAssetHandlingType;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteMaintenanceAssetHandlingType extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $maintenance_asset_handling_type = MaintenanceAssetHandlingType::find($dto['maintenance_asset_handling_type_id']);

        $this->results['message'] = "Maintenance asset handling type successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($maintenance_asset_handling_type, $dto);
    }

    public function prepare ($dto) {
        $dto['maintenance_asset_handling_type_id'] = $this->findIdByUuid(MaintenanceAssetHandlingType::query(), $dto['maintenance_asset_handling_type_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_asset_handling_type_uuid' => ['required', 'uuid', new ExistsUuid('asset_sub_categories')]
        ];
    }

}
