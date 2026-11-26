<?php
namespace App\Services\AssetBrandService;

use App\Models\AssetBrand;
use App\Models\FileStorage;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteAssetBrand extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $asset_brand = AssetBrand::find($dto['asset_brand_id']);

        if (isset($asset_brand->photo_id)) {
                FileStorage::find($asset_brand->photo_id)->update([
                'is_used' => false
            ]);
        }

        $this->results['message'] = "Asset Brand successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($asset_brand, $dto);
    }

    public function prepare ($dto) {
        $dto['asset_brand_id'] = $this->findIdByUuid(AssetBrand::query(), $dto['asset_brand_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'asset_brand_uuid' => ['required', 'uuid', new ExistsUuid('asset_brands')]
        ];
    }

}
