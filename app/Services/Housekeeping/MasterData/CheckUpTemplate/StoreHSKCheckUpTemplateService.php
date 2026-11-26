<?php

namespace App\Services\Housekeeping\MasterData\CheckUpTemplate;

use App\Enums\MasterData\CheckUpTemplateStatus;
use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\Housekeeping\MasterData\CheckUpTemplate;
use App\Models\Site;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Validation\Rule;

class StoreHSKCheckUpTemplateService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = new CheckUpTemplate;

        $model->site_id = $dto['site_id'];
        $model->area_location_id = $dto['area_location_id'];
        $model->area_id = $dto['area_id'];
        $model->name = $dto['name'];
        $model->code = $dto['code'];
        $model->description = $dto['description'] ?? null;
        $model->status = $dto['status'];

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Check Up Template successfully stored.';
    }

    public function prepare($dto)
    {
        if(isset($dto['site_uuid']))
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);

        if(isset($dto['area_location_uuid']))
            $dto['area_location_id'] = $this->findIdByUuid(AreaLocation::query(), $dto['area_location_uuid']);

        if(isset($dto['area_uuid']))
            $dto['area_id'] = $this->findIdByUuid(Area::query(), $dto['area_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'site_id' => ['nullable', 'integer', new ExistsId(new Site)],
            'site_uuid' => ['required_without:site_id', 'uuid', new ExistsUuid(new Site)],

            'area_location_id' => ['nullable', 'integer', new ExistsId(new AreaLocation)],
            'area_location_uuid' => ['required_without:area_location_id', 'uuid', new ExistsUuid(new AreaLocation)],

            'area_id' => ['nullable', 'integer', new ExistsId(new Area)],
            'area_uuid' => ['required_without:area_id', 'uuid', new ExistsUuid(new Area)],

            'name' => ['required', 'string', new UniqueData('hsk_md_check_up_templates', 'name')],
            'code' => ['required', 'string', new UniqueData('hsk_md_check_up_templates', 'code')],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::enum(CheckUpTemplateStatus::class)]
        ];
    }
}
