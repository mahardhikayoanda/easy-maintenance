<?php
namespace App\Services\MaintenanceAssetService;

use App\Models\MaintenanceAsset;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateIsgantiSparepartStatus extends DefaultService implements ServiceInterface {


    public function process($dto)
    {

        $dto = $this->prepare($dto);

        $maintenance_asset = MaintenanceAsset::find($dto['maintenance_asset_id']);

        $maintenance_asset->is_ganti_sparepart = $dto['is_ganti_sparepart'];

        $this->prepareAuditUpdate($maintenance_asset);

        $maintenance_asset->save();
        $this->results['message'] = "Ganti sparepart status successfully updated";
        $this->results['data'] = $maintenance_asset;
    }

    public function prepare ($dto) {

        $dto['maintenance_asset_id'] = $this->findIdByUuid(MaintenanceAsset::query(), $dto['maintenance_asset_uuid']);
        return $dto;
    }


    public function rules ($dto) {
        return [
            'maintenance_asset_uuid' => ['required','uuid', new ExistsUuid('maintenance_assets')],
            'is_ganti_sparepart' => ['required','boolean']
        ];
    }

}
