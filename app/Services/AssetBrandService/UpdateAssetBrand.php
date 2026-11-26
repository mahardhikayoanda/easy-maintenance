<?php
namespace App\Services\AssetBrandService;

use App\Models\AssetBrand;
use App\Models\FileStorage;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateAssetBrand extends DefaultService implements ServiceInterface {



    public function process ($dto) {

        $dto = $this->prepare($dto);
        $asset_brand = AssetBrand::find($dto['asset_brand_id']);

        if (isset($dto['photo_id'])) {
            if ($asset_brand->photo_id != null) {
                FileStorage::find($asset_brand->photo_id)->update(['is_used'=>false]);
            }
            FileStorage::find($dto['photo_id'])->update(['is_used'=>true]);
        }

        $asset_brand->photo_id = $dto['photo_id'] ?? $asset_brand->photo_id;
        $asset_brand->name = $dto['name'] ?? $asset_brand->name;
        $asset_brand->code = $dto['code'] ?? $asset_brand->code;
        $asset_brand->description = $dto['description'] ?? $asset_brand->description;

        $this->prepareAuditUpdate($asset_brand);
        $asset_brand->save();

        $this->results['message'] = "Asset brand successfully updated";
        $this->results['data'] = $asset_brand;

    }

    public function prepare ($dto) {
        $dto['asset_brand_id'] = $this->findIdByUuid(AssetBrand::query(), $dto['asset_brand_uuid']);
        if (isset($dto['photo_uuid'])) {
            $dto['photo_id'] = $this->findIdByUuid(FileStorage::query(), $dto['photo_uuid']);
        }
        return $dto;
    }

    public function rules ($dto) {
        return [
            'asset_brand_uuid' => ['required', 'uuid', new ExistsUuid('asset_brands')],
            'name' => [ 'required', new UniqueData('asset_brands','name', $dto['asset_brand_uuid']) ],
            'code' => [ 'required', new UniqueData('asset_brands','code', $dto['asset_brand_uuid']) ],
            'description' => [ null ],
        ];
    }

}
