<?php
namespace App\Services\SiteAssetService;

use App\Models\FileStorage;
use App\Models\SiteAsset;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteSiteAsset extends DefaultService implements ServiceInterface {

    public function process ($dto) {

        $dto = $this->prepare($dto);

        $site_asset = SiteAsset::find($dto['site_asset_id']);

        $this->results['message'] = "Delete site asset successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($site_asset, $dto);

    }

    public function prepare ($dto) {
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_asset_uuid' => ['required', 'uuid', new ExistsUuid('site_assets')]
        ];
    }

}
