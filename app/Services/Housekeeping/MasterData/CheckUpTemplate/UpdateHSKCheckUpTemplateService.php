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

class UpdateHSKCheckUpTemplateService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = CheckUpTemplate::find($dto['check_up_template_id']);

        $model->site_id = $dto['site_id'] ?? $model->site_id;
        $model->area_location_id = $dto['area_location_id'] ?? $model->area_location_id;
        $model->area_id = $dto['area_id'] ?? $model->area_id;
        $model->name = $dto['name'] ?? $model->name;
        $model->code = $dto['code'] ?? $model->code;
        $model->description = $dto['description'] ?? $model->description;
        $model->status = $dto['status'] ?? $model->status;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Check Up Template successfully updated.';
    }

    public function prepare($dto)
    {
        if(isset($dto['check_up_template_uuid']))
            $dto['check_up_template_id'] = $this->findIdByUuid(CheckUpTemplate::query(), $dto['check_up_template_uuid']);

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
            'check_up_template_id' => ['nullable', 'integer', new ExistsId(new CheckUpTemplate)],
            'check_up_template_uuid' => ['required_without:check_up_template_id', 'uuid', new ExistsUuid(new CheckUpTemplate)],

            'site_id' => ['nullable', 'integer', new ExistsId(new Site)],
            'site_uuid' => ['nullable', 'uuid', new ExistsUuid(new Site)],

            'area_location_id' => ['nullable', 'integer', new ExistsId(new AreaLocation)],
            'area_location_uuid' => ['nullable', 'uuid', new ExistsUuid(new AreaLocation)],

            'area_id' => ['nullable', 'integer', new ExistsId(new Area)],
            'area_uuid' => ['nullable', 'uuid', new ExistsUuid(new Area)],

            'name' => ['nullable', 'string', new UniqueData('hsk_md_check_up_templates', 'name', $dto['check_up_template_id'] ?? $dto['check_up_template_uuid'])],
            'code' => ['nullable', 'string', new UniqueData('hsk_md_check_up_templates', 'code', $dto['check_up_template_id'] ?? $dto['check_up_template_uuid'])],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', Rule::enum(CheckUpTemplateStatus::class)],

            'version' => ['required', 'integer'],
        ];
    }
}
