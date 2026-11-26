<?php
namespace App\Services\AssetCategoryService;

use App\Models\AssetCategory;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteAssetCategory extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $asset_category = AssetCategory::find($dto['asset_category_id']);

        $this->results['message'] = "Asset Category successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($asset_category, $dto);
    }

    public function prepare ($dto) {
        $dto['asset_category_id'] = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'asset_category_uuid' => ['required', 'uuid', new ExistsUuid('asset_categories')]
        ];
    }

}
