<?php
namespace App\Services\MaintenanceAssetHandlingTypeService;

use App\Models\AssetCategory;
use App\Models\AssetSubCategory;
use App\Models\MaintenanceAssetHandlingType;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateMaintenanceAssetHandlingType extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $maintenance_asset_handling_type = MaintenanceAssetHandlingType::find($dto['maintenance_asset_handling_type_id']);

        $maintenance_asset_handling_type->asset_category_id = $dto['asset_category_id'] ?? $maintenance_asset_handling_type->asset_category_id;
        $maintenance_asset_handling_type->asset_sub_category_id = $dto['asset_sub_category_id'] ?? $maintenance_asset_handling_type->asset_sub_category_id;
        $maintenance_asset_handling_type->name = $dto['name'] ?? $maintenance_asset_handling_type->name;
        $maintenance_asset_handling_type->unit_of_measure = $dto['unit_of_measure'] ?? $maintenance_asset_handling_type->unit_of_measure;
        $maintenance_asset_handling_type->code = $dto['code'] ?? $maintenance_asset_handling_type->code;
        $maintenance_asset_handling_type->description = $dto['description'] ?? $maintenance_asset_handling_type->description;

        $this->prepareAuditUpdate($maintenance_asset_handling_type);
        $maintenance_asset_handling_type->save();

        $this->results['message'] = "Maintenance asset handling type successfully updated";
        $this->results['data'] = $maintenance_asset_handling_type;
    }

    public function prepare ($dto) {
        $dto['maintenance_asset_handling_type_id'] = $this->findIdByUuid(MaintenanceAssetHandlingType::query(), $dto['maintenance_asset_handling_type_uuid']);
        $dto['asset_category_id'] = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
        $dto['asset_sub_category_id'] = $this->findIdByUuid(AssetSubCategory::query(), $dto['asset_sub_category_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'asset_category_uuid' => [ 'required','uuid', new ExistsUuid('asset_categories') ],
            'asset_sub_category_uuid' => [ 'nullable','uuid', new ExistsUuid('asset_sub_categories')  ],
            'maintenance_asset_handling_type_uuid' => ['required', 'uuid', new ExistsUuid('maintenance_asset_handling_types')],
            'name' => [ 'required', new UniqueData('maintenance_asset_handling_types','name', $dto['maintenance_asset_handling_type_uuid']) ],
            'code' => [ 'required', new UniqueData('maintenance_asset_handling_types','code', $dto['maintenance_asset_handling_type_uuid']) ],
            'unit_of_measure' => ['nullable'],
            'description' => ['nullable'],
        ];
    }

}
