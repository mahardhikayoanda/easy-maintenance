<?php
namespace App\Services\AssetCategoryService;

use App\Models\AssetCategory;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreAssetCategory extends DefaultService implements ServiceInterface {

    public function process ($dto) {

        $dto = $this->prepare($dto);
        $asset_category = new AssetCategory;

        $asset_category->name = $dto['name'];
        $asset_category->code = $dto['code'];
        $asset_category->description = $dto['description'];

        $this->prepareAuditActive($asset_category);
        $this->prepareAuditInsert($asset_category);
        $asset_category->save();

        $this->results['message'] = "Asset category successfully stored";
        $this->results['data'] = $asset_category;

    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [
            'name' => [ 'required', new UniqueData('asset_categories','name') ],
            'code' => [ 'required', new UniqueData('asset_categories','code') ],
            'description' => [ null ],
        ];
    }

}
