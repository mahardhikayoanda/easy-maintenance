<?php
namespace App\Services\TechnicianOnMaintenanceAsset;

use App\Exceptions\CustomException;
use App\Models\MaintenanceAsset;
use App\Models\TechnicianOnAssetMaintenance;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddTechnicianOnMaintenanceAsset extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if ( TechnicianOnAssetMaintenance::where('technician_id', $dto['technician_id'])->where('maintenance_asset_id', $dto['maintenance_asset_id'])->first() == null ) {
            TechnicianOnAssetMaintenance::insert([
                'technician_id' => $dto['technician_id'],
                'maintenance_asset_id' => $dto['maintenance_asset_id'],
            ]);
            $message = "Technician successfully addded";
        } else {
            throw new CustomException('Technician already assigned', 400);
        }

        $this->results['message'] = $message;
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        if (isset($dto['technician_uuid']))
        $dto['technician_id'] = $this->findIdByUuid(User::query(), $dto['technician_uuid']);

        if (isset($dto['maintenance_asset_uuid']))
        $dto['maintenance_asset_id'] = $this->findIdByUuid(MaintenanceAsset::query(), $dto['maintenance_asset_uuid']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'technician_uuid' => ['required_without:technician_id', 'uuid', new ExistsUuid('users')],
            'technician_id' => ['nullable', 'integer'],
            'maintenance_asset_uuid' => [ 'required_without:maintenance_asset_id', 'uuid', new ExistsUuid('maintenance_assets')],
            'maintenance_asset_id' => ['nullable', 'integer']
        ];
    }

    public function messages ($dto) {
        return [
            'technician_uuid.required' => "Technician required!",
            'maintenance_asset_uuid.required' => "Maintenance Asset required!"
        ];
    }

}



