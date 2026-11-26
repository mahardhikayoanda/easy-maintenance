<?php
namespace App\Services\AssetSubCategoryService;

use App\Models\AssetCategory;
use App\Models\AssetSubCategory;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateAssetSubCategory extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $asset_sub_category = AssetSubCategory::find($dto['asset_sub_category_id']);

        $asset_sub_category->asset_category_id = $dto['asset_category_id'] ?? $asset_sub_category->asset_category_id;
        $asset_sub_category->name = $dto['name'] ?? $asset_sub_category->name;
        $asset_sub_category->code = $dto['code'] ?? $asset_sub_category->code;
        $asset_sub_category->description = $dto['description'] ?? $asset_sub_category->description;

        $this->prepareAuditUpdate($asset_sub_category);

        $asset_sub_category->save();

        $this->results['message'] = "Asset sub category successfully updated";
        $this->results['data'] = $asset_sub_category;
    }

    public function prepare ($dto) {
        $dto['asset_sub_category_id'] = $this->findIdByUuid(AssetSubCategory::query(), $dto['asset_sub_category_uuid']);
        $dto['asset_category_id'] = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'asset_sub_category_uuid' => ['required', 'uuid', new ExistsUuid('asset_sub_categories')],
            'asset_category_uuid' => ['required', 'uuid', new ExistsUuid('asset_categories')],
            'name' => ['required', new UniqueData('asset_sub_categories','name', $dto['asset_sub_category_uuid'])],
            'code' => ['required', new UniqueData('asset_sub_categories','code', $dto['asset_sub_category_uuid'])],
            'description' => ['nullable']
        ];
    }

}
