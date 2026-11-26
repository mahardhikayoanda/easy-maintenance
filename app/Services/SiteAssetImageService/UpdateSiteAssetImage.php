<?php
namespace App\Services\SiteAssetImageService;

use App\Models\FileStorage;
use App\Models\SiteAsset;
use App\Models\SiteAssetImage;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateSiteAssetImage extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $site_asset_image = SiteAssetImage::find($dto['site_asset_image_id']);

        if (isset($dto['image_id'])) {
            if ($site_asset_image->image_id != null) {
                FileStorage::find($site_asset_image->image_id)->update(['is_used'=>false]);
            }
            FileStorage::find($dto['image_id'])->update(['is_used'=>true]);
        }

        $site_asset_image->site_asset_id = $dto['site_asset_id'] ?? $site_asset_image->site_asset_id;
        $site_asset_image->image_id = $dto['image_id'] ?? $site_asset_image->image_id;
        $site_asset_image->name = $dto['name'] ?? $site_asset_image->name;
        $site_asset_image->code = $dto['code'] ?? $site_asset_image->code;
        $site_asset_image->address = $dto['address'] ?? $site_asset_image->address;

        $this->prepareAuditUpdate($site_asset_image);

        $this->results['message'] = "Site asset image successfully updated";
        $this->results['data'] = $site_asset_image;
    }

    public function prepare ($dto) {
        $dto['site_asset_image_id'] = $this->findIdByUuid(SiteAssetImage::query(), $dto['site_asset_image_uuid']);
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        $dto['image_id'] = $this->findIdByUuid(FileStorage::query(), $dto['image_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_asset_image_uuid' => ['required', 'uuid', new ExistsUuid('site_asset_images')],
            'site_asset_uuid' => ['requried','uuid', new ExistsUuid('site_assets')],
            'image_uuid' => ['requried','uuid', new ExistsUuid('image_storages')],
            'name' => ['nullable'],
            'code' => ['nullable'],
            'address' => ['nullable'],
        ];
    }

}
