<?php
namespace App\Services\AssetSubCategoryService;

use App\Models\AssetCategory;
use App\Models\AssetSubCategory;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreAssetSubCategory extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $asset_sub_category = new AssetSubCategory;

        $asset_sub_category->asset_category_id = $dto['asset_category_id'];
        $asset_sub_category->name = $dto['name'];
        $asset_sub_category->code = $dto['code'];
        $asset_sub_category->description = $dto['description'];

        $this->prepareAuditActive($asset_sub_category);
        $this->prepareAuditInsert($asset_sub_category);

        $asset_sub_category->save();

        $this->results['message'] = "Asset sub category successfully stored";
        $this->results['data'] = $asset_sub_category;
    }

    public function prepare ($dto) {
        $dto['asset_category_id'] = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
        return $dto;
    }

    public function rules ($dto) {

        return [
            'asset_category_uuid' => ['required', 'uuid', new ExistsUuid('asset_categories')],
            'name' => ['required', new UniqueData('asset_sub_categories','name')],
            'code' => ['required', new UniqueData('asset_sub_categories','code')],
            'description' => ['nullable']
        ];

    }

    public function messages ($dto) {
        return [
            'asset_category_uuid.required' => 'Asset category required.'
        ];
    }

}
