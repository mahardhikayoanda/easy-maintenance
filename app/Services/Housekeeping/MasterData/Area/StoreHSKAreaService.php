<?php

namespace App\Services\Housekeeping\MasterData\Area;

use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreHSKAreaService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = new Area;

        $model->area_location_id = $dto['area_location_id'];
        $model->name = $dto['name'];
        $model->code = $dto['code'];
        $model->description = $dto['description'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Area successfully stored.';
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

            'name' => ['required', 'string', new UniqueData('hsk_md_areas', 'name')],
            'code' => ['required', 'string', new UniqueData('hsk_md_areas', 'code')],
            'description' => ['nullable', 'string'],
        ];
    }
}
