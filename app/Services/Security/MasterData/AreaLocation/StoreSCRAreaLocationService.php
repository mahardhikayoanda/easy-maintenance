<?php

namespace App\Services\Security\MasterData\AreaLocation;

use App\Models\Security\MasterData\AreaLocation;
use App\Models\Site;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreSCRAreaLocationService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = new AreaLocation;

        $model->site_id = $dto['site_id'];
        $model->name = $dto['name'];
        $model->code = $dto['code'];
        $model->description = $dto['description'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Area Location successfully stored.';
    }

    public function prepare($dto)
    {
        if(isset($dto['site_uuid']))
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'site_id' => ['nullable', 'integer', new ExistsId(new Site)],
            'site_uuid' => ['required_without:site_id', 'uuid', new ExistsUuid(new Site)],
            
            'name' => ['required', 'string', new UniqueData('scr_md_area_locations', 'name')],
            'code' => ['required', 'string', new UniqueData('scr_md_area_locations', 'code')],
            'description' => ['nullable', 'string'],
        ];
    }
}
