<?php
namespace App\Services\SiteAssetHandlingTypeService;

use App\Exceptions\CustomException;
use App\Models\MaintenanceAssetHandlingType;
use App\Models\SiteAsset;
use App\Models\SiteAssetHandlingType;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddSiteAssetHandlingType extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);


        if ( SiteAssetHandlingType::where('maintenance_asset_handling_type_id', $dto['maintenance_asset_handling_type_id'])
        ->where('site_asset_id', $dto['site_asset_id'])->first() == null ) {
            SiteAssetHandlingType::insert([
                'maintenance_asset_handling_type_id' => $dto['maintenance_asset_handling_type_id'],
                'site_asset_id' => $dto['site_asset_id'],
            ]);
        } else {
            throw new CustomException("Pengecekan sudah ada untuk aset ini", 500);
        }

        $this->results['message'] = "Site asset handling type successfully added";
        $this->results['data'] = [];
    }

    public function prepare ($dto) {
        $dto['maintenance_asset_handling_type_id'] = $this->findIdByUuid(MaintenanceAssetHandlingType::query(), $dto['maintenance_asset_handling_type_uuid']);
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_asset_handling_type_uuid' => ['required','uuid', new ExistsUuid('maintenance_asset_handling_types')],
            'site_asset_uuid' => ['required','uuid', new ExistsUuid('site_assets')]
        ];
    }

    public function messages ($dto) {
        return [
            'maintenance_asset_handling_type_uuid.required' => "Tipe pengecekan required"
        ];
    }

}
