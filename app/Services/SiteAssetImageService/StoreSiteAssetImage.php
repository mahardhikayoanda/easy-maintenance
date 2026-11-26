<?php
namespace App\Services\SiteAssetImageService;

use App\Models\FileStorage;
use App\Models\SiteAsset;
use App\Models\SiteAssetImage;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreSiteAssetImage extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $site_asset_image = new SiteAssetImage;

        if (isset($dto['photo_id'])) {
            FileStorage::find($dto['photo_id'])->update(['is_used'=>true]);
        }

        $site_asset_image->site_asset_id = $dto['site_asset_id'];
        $site_asset_image->photo_id = $dto['photo_id'];
        $site_asset_image->name = $dto['name'] ?? null;
        $site_asset_image->code = $dto['code'] ?? null;
        $site_asset_image->address = $dto['address'] ?? null;

        $this->prepareAuditActive($site_asset_image);
        $this->prepareAuditInsert($site_asset_image);

        $this->results['message'] = "Site asset image successfully stored";
        $this->results['data'] = $site_asset_image;

        $site_asset_image->save();
    }

    public function prepare ($dto) {
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        $dto['photo_id'] = $this->findIdByUuid(FileStorage::query(), $dto['photo_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_asset_uuid' => ['required','uuid', new ExistsUuid('site_assets')],
            'photo_uuid' => ['required','uuid', new ExistsUuid('file_storages')],
            'name' => ['nullable'],
            'code' => ['nullable'],
            'address' => ['nullable'],
        ];
    }

}
