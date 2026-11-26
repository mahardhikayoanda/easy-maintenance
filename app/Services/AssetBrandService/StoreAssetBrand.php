<?php
namespace App\Services\AssetBrandService;

use App\Models\AssetBrand;
use App\Models\FileStorage;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreAssetBrand extends DefaultService implements ServiceInterface {

    public function process ($dto) {

        $dto = $this->prepare($dto);
        $asset_brand = new AssetBrand;

        if (isset($dto['photo_id'])) {
            FileStorage::find($dto['photo_id'])->update(['is_used'=>true]);
        }

        $asset_brand->photo_id = $dto['photo_id'] ?? null;
        $asset_brand->name = $dto['name'];
        $asset_brand->code = $dto['code'];
        $asset_brand->description = $dto['description'];

        $this->prepareAuditActive($asset_brand);
        $this->prepareAuditInsert($asset_brand);
        $asset_brand->save();

        $this->results['message'] = "Asset brand successfully stored";
        $this->results['data'] = $asset_brand;

    }

    public function prepare ($dto) {

        if (isset($dto['photo_uuid'])) {
            $dto['photo_id'] = $this->findIdByUuid(FileStorage::query(), $dto['photo_uuid']);
        }

        return $dto;

    }

    public function rules ($dto) {
        return [
            'name' => [ 'required', new UniqueData('asset_brands','name') ],
            'code' => [ 'required', new UniqueData('asset_brands','code') ],
            'code' => [ null ],
            'description' => [ null ],
        ];
    }

}
