<?php
namespace App\Services\AssetSubCategoryService;

use App\Models\AssetSubCategory;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteAssetSubCategory extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $asset_sub_category = AssetSubCategory::find($dto['asset_sub_category_id']);

        $this->results['message'] = "Asset Sub Category successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($asset_sub_category, $dto);
    }

    public function prepare ($dto) {
        $dto['asset_sub_category_id'] = $this->findIdByUuid(AssetSubCategory::query(), $dto['asset_sub_category_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'asset_sub_category_uuid' => ['required', 'uuid', new ExistsUuid('asset_sub_categories')]
        ];
    }

}
