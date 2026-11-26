<?php

namespace App\Services\Housekeeping\MasterData\Area;

use App\Models\Housekeeping\MasterData\Area;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteHSKAreaService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = Area::find($dto['area_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Area successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['area_uuid']))
            $dto['area_id'] = $this->findIdByUuid(Area::query(), $dto['area_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'area_id' => ['nullable', 'integer', new ExistsId(new Area)],
            'area_uuid' => ['required_without:area_id', 'uuid', new ExistsUuid(new Area)],

            'version' => ['required', 'integer'],
        ];
    }
}
