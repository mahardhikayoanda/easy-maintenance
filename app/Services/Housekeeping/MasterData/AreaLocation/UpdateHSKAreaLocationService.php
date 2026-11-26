<?php

namespace App\Services\Housekeeping\MasterData\AreaLocation;

use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\Site;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateHSKAreaLocationService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = AreaLocation::find($dto['area_location_id']);

        $model->site_id = $dto['site_id'] ?? $model->site_id;
        $model->name = $dto['name'] ?? $model->name;
        $model->code = $dto['code'] ?? $model->code;
        $model->description = $dto['description'] ?? $model->description;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Area Location successfully updated.';
    }

    public function prepare($dto)
    {
        if(isset($dto['area_location_uuid']))
            $dto['area_location_id'] = $this->findIdByUuid(AreaLocation::query(), $dto['area_location_uuid']);

        if(isset($dto['site_uuid']))
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'area_location_id' => ['nullable', 'integer', new ExistsId(new AreaLocation)],
            'area_location_uuid' => ['required_without:area_location_id', 'uuid', new ExistsUuid(new AreaLocation)],

            'site_id' => ['nullable', 'integer', new ExistsId(new Site)],
            'site_uuid' => ['nullable', 'uuid', new ExistsUuid(new Site)],

            'name' => ['nullable', 'string', new UniqueData('hsk_md_area_locations', 'name', $dto['area_location_id'] ?? $dto['area_location_uuid'])],
            'code' => ['nullable', 'string', new UniqueData('hsk_md_area_locations', 'code', $dto['area_location_id'] ?? $dto['area_location_uuid'])],
            'description' => ['nullable', 'string'],

            'version' => ['required', 'integer'],
        ];
    }
}
