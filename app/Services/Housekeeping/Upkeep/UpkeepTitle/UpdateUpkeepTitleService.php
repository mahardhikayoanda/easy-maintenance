<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepTitle;

use App\Models\Housekeeping\Upkeep\UpkeepRecurrenceType;
use App\Models\Housekeeping\Upkeep\UpkeepTitle;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateUpkeepTitleService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = UpkeepTitle::find($dto['upkeep_title_id']);

        $model->site_id = $dto['site_id'] ?? $model->site_id;
        $model->upkeep_recurrence_type_id = $dto['upkeep_recurrence_type_id'] ?? $model->upkeep_recurrence_type_id;
        $model->manager_id = $dto['manager_id'] ?? $model->manager_id;
        $model->title = $dto['title'] ?? $model->title;
        $model->description = $dto['description'] ?? $model->description;
        $model->site_name = $dto['site_name'] ?? $model->site_name;
        $model->site_address = $dto['site_address'] ?? $model->site_address;
        $model->weekly_recurrence_type = $dto['weekly_recurrence_type'] ?? $model->weekly_recurrence_type;
        $model->start_date = $dto['start_date'] ?? $model->start_date;
        $model->end_date = $dto['end_date'] ?? $model->end_date;
        $model->time = $dto['time'] ?? $model->time;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Upkeep Title successfully updated.';
    }

    public function prepare($dto)
    {
        $dto['upkeep_title_id'] = $this->findIdByUuid(UpkeepTitle::query(), $dto['upkeep_asset_handling_type_uuid']);

        if (isset($dto['site_uuid'])) {
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $site = Site::find($dto['site_id']);
            $dto['site_name'] = $site->name;
            $dto['site_address'] = $site->address;
        }
        
        if (isset($dto['manager_uuid'])) {
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        if (isset($dto['upkeep_recurrence_type_uuid'])) {
            $dto['upkeep_recurrence_type_id'] = $this->findIdByUuid(UpkeepRecurrenceType::query(), $dto['upkeep_recurrence_type_uuid']);
        }
        return $dto;
    }

    public function rules($dto)
    {
        return [
            'upkeep_title_id' => ['nullable', 'integer', new ExistsId(new UpkeepTitle())],
            'upkeep_title_uuid' => ['required_without:upkeep_title_id', 'uuid', new ExistsUuid(new UpkeepTitle())],

            'upkeep_recurrence_type_id' => ['nullable', 'integer', new ExistsId(new UpkeepRecurrenceType())],
            'upkeep_recurrence_type_uuid' => ['nullable', 'uuid', new ExistsUuid(new UpkeepRecurrenceType())],

            'name' => ['nullable', 'string', new UniqueData('hsk_md_areas', 'name', $dto['area_id'] ?? $dto['area_uuid'])],
            'code' => ['nullable', 'string', new UniqueData('hsk_md_areas', 'code', $dto['area_id'] ?? $dto['area_uuid'])],
            'description' => ['nullable', 'string'],

            'version' => ['required', 'integer'],
        ];
    }
}
