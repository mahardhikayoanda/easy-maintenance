<?php

namespace App\Services\Security\MasterData\Area;

use App\Models\Area as EngineeringArea;
use App\Models\Security\MasterData\Area;
use App\Models\Security\MasterData\AreaLocation;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateSCRAreaService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = Area::find($dto['area_id']);

        $model->area_location_id = $dto['area_location_id'] ?? $model->area_location_id;
        $model->name = $dto['name'] ?? $model->name;
        $model->code = $dto['code'] ?? $model->code;
        $model->description = $dto['description'] ?? $model->description;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Area successfully updated.';
    }

    public function prepare($dto)
    {
        if(isset($dto['area_uuid']))
            $dto['area_id'] = $this->findIdByUuid(Area::query(), $dto['area_uuid']);

        if(isset($dto['area_location_uuid']))
            $dto['area_location_id'] = $this->findIdByUuid(AreaLocation::query(), $dto['area_location_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'area_id' => ['nullable', 'integer', new ExistsId(new Area)],
            'area_uuid' => ['required_without:area_id', 'uuid', new ExistsUuid(new Area)],

            'area_location_id' => ['nullable', 'integer', new ExistsId(new AreaLocation)],
            'area_location_uuid' => ['nullable', 'uuid', new ExistsUuid(new AreaLocation)],

            'name' => ['nullable', 'string', new UniqueData('scr_md_areas', 'name', $dto['area_id'] ?? $dto['area_uuid'])],
            'code' => ['nullable', 'string', new UniqueData('scr_md_areas', 'code', $dto['area_id'] ?? $dto['area_uuid'])],
            'description' => ['nullable', 'string'],

            'version' => ['required', 'integer'],
        ];
    }
}
