<?php
namespace App\Services\AreaSiteAssetService;

use App\Models\AreaSiteAsset;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteAreaSiteAsset extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $area = AreaSiteAsset::find($dto['area_site_asset_id']);

        $this->results['message'] = "Asset Brand successfully deleted";
        $this->results['data'] =  $this->activeAndRemoveData($area, $dto);
    }

    public function prepare ($dto) {
        $dto['area_site_asset_id'] = $this->findIdByUuid(AreaSiteAsset::query(), $dto['area_site_asset_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'area_site_asset_uuid' => ['required', 'uuid', new ExistsUuid('area_site_assets')]
        ];
    }

}
