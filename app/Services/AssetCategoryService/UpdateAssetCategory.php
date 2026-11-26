<?php
namespace App\Services\AssetCategoryService;

use App\Models\AssetCategory;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateAssetCategory extends DefaultService implements ServiceInterface {

    public function process ($dto) {

        $dto = $this->prepare($dto);
        $asset_category = AssetCategory::find($dto['asset_category_id']);

        $asset_category->name = $dto['name'] ?? $asset_category->name;
        $asset_category->code = $dto['code'] ?? $asset_category->code;
        $asset_category->description = $dto['description'] ?? $asset_category->description;

        $this->prepareAuditUpdate($asset_category);
        $asset_category->save();

        $this->results['message'] = "Asset category successfully updated";
        $this->results['data'] = $asset_category;

    }

    public function prepare ($dto) {
        $dto['asset_category_id'] = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'asset_category_uuid' => ['required', 'uuid', new ExistsUuid('asset_categories') ],
            'name' => [ 'required', new UniqueData('asset_categories','name', $dto['asset_category_uuid']) ],
            'code' => [ 'nullable', new UniqueData('asset_categories','code', $dto['asset_category_uuid']) ],
            'description' => ['nullable'],
        ];
    }

}
