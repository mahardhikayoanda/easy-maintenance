<?php
namespace App\Services\MaintenanceAssetHandlingTypeService;

use App\Models\AssetCategory;
use App\Models\AssetSubCategory;
use App\Models\MaintenanceAssetHandlingType;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreMaintenanceAssetHandlingType extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $maintenance_asset_handling_type = new MaintenanceAssetHandlingType;

        $maintenance_asset_handling_type->asset_category_id = $dto['asset_category_id'];
        $maintenance_asset_handling_type->asset_sub_category_id = $dto['asset_sub_category_id'];
        $maintenance_asset_handling_type->name = $dto['name'];
        $maintenance_asset_handling_type->unit_of_measure = $dto['unit_of_measure'];
        $maintenance_asset_handling_type->code = $dto['code'];
        $maintenance_asset_handling_type->description = $dto['description'];

        $this->prepareAuditActive($maintenance_asset_handling_type);
        $this->prepareAuditInsert($maintenance_asset_handling_type);
        $maintenance_asset_handling_type->save();

        $this->results['message'] = "Maintenance asset handling type successfully stored";
        $this->results['data'] = $maintenance_asset_handling_type;
    }

    public function prepare ($dto) {
        $dto['asset_category_id'] = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
        $dto['asset_sub_category_id'] = $this->findIdByUuid(AssetSubCategory::query(), $dto['asset_sub_category_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'asset_category_uuid' => [ 'required','uuid', new ExistsUuid('asset_categories') ],
            'asset_sub_category_uuid' => [ 'nullable','uuid', new ExistsUuid('asset_sub_categories')  ],
            'name' => [ 'required', new UniqueData('maintenance_asset_handling_types','name') ],
            'code' => [ 'required', new UniqueData('maintenance_asset_handling_types','code') ],
            'unit_of_measure' => ['required'],
            'description' => ['nullable'],
        ];
    }

}
