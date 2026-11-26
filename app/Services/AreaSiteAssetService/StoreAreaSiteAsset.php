<?php
namespace App\Services\AreaSiteAssetService;

use App\Models\Area;
use App\Models\AreaSiteAsset;
use App\Models\FileStorage;
use App\Models\SiteAsset;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreAreaSiteAsset extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $area_site_asset = new AreaSiteAsset();

        $area_site_asset->area_id = $dto['area_id'];
        $area_site_asset->site_asset_id = $dto['site_asset_id'];

        $this->prepareAuditActive($area_site_asset);
        $this->prepareAuditInsert($area_site_asset);
        $area_site_asset->save();

        $this->results['message'] = "Area site asset successfully stored";
        $this->results['data'] = $area_site_asset;
    }

    public function prepare ($dto) {
        $dto['area_id'] = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'area_uuid' => ['required', 'uuid', new ExistsUuid('areas')],
            'site_asset_uuid' => ['required', 'uuid', new ExistsUuid('site_assets')]
        ];
    }

}
