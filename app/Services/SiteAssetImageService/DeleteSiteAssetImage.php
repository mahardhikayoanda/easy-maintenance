<?php
namespace App\Services\SiteAssetImageService;

use App\Models\FileStorage;
use App\Models\SiteAssetImage;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteSiteAssetImage extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $site_asset_image = SiteAssetImage::find($dto['site_asset_image_id']);
        FileStorage::find($site_asset_image->photo_id)->update([
            'is_used' => false
        ]);
        $this->results['message'] = "Maintenance asset handling type successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($site_asset_image, $dto);
    }

    public function prepare ($dto) {
        $dto['site_asset_image_id'] = $this->findIdByUuid(SiteAssetImage::query(), $dto['site_asset_image_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_asset_image_uuid' => ['required', 'uuid', new ExistsUuid('site_asset_images')]
        ];
    }

}
