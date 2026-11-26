<?php

namespace App\Services\Housekeeping\MasterData\AreaLocation;

use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteHSKAreaLocationService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = AreaLocation::find($dto['area_location_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Area Location successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['area_location_uuid']))
            $dto['area_location_id'] = $this->findIdByUuid(AreaLocation::query(), $dto['area_location_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'area_location_id' => ['nullable', 'integer', new ExistsId(new AreaLocation)],
            'area_location_uuid' => ['required_without:area_location_id', 'uuid', new ExistsUuid(new AreaLocation)],

            'version' => ['required', 'integer'],
        ];
    }
}
