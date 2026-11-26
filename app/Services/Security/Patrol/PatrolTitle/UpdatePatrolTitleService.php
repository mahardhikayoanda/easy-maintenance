<?php

namespace App\Services\Security\Patrol\PatrolTitle;

use App\Models\Security\Patrol\PatrolRecurrenceType;
use App\Models\Security\Patrol\PatrolTitle;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdatePatrolTitleService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = PatrolTitle::find($dto['patrol_title_id']);

        $model->site_id = $dto['site_id'] ?? $model->site_id;
        $model->patrol_recurrence_type_id = $dto['patrol_recurrence_type_id'] ?? $model->patrol_recurrence_type_id;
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
        $this->results['message'] = 'Patrol Title successfully updated.';
    }

    public function prepare($dto)
    {
        $dto['patrol_title_id'] = $this->findIdByUuid(PatrolTitle::query(), $dto['patrol_asset_handling_type_uuid']);

        if (isset($dto['site_uuid'])) {
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $site = Site::find($dto['site_id']);
            $dto['site_name'] = $site->name;
            $dto['site_address'] = $site->address;
        }
        
        if (isset($dto['manager_uuid'])) {
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        if (isset($dto['patrol_recurrence_type_uuid'])) {
            $dto['patrol_recurrence_type_id'] = $this->findIdByUuid(PatrolRecurrenceType::query(), $dto['patrol_recurrence_type_uuid']);
        }
        return $dto;
    }

    public function rules($dto)
    {
        return [
            'patrol_title_id' => ['nullable', 'integer', new ExistsId(new PatrolTitle())],
            'patrol_title_uuid' => ['required_without:patrol_title_id', 'uuid', new ExistsUuid(new PatrolTitle())],

            'patrol_recurrence_type_id' => ['nullable', 'integer', new ExistsId(new PatrolRecurrenceType())],
            'patrol_recurrence_type_uuid' => ['nullable', 'uuid', new ExistsUuid(new PatrolRecurrenceType())],

            'name' => ['nullable', 'string', new UniqueData('scr_md_areas', 'name', $dto['area_id'] ?? $dto['area_uuid'])],
            'code' => ['nullable', 'string', new UniqueData('scr_md_areas', 'code', $dto['area_id'] ?? $dto['area_uuid'])],
            'description' => ['nullable', 'string'],

            'version' => ['required', 'integer'],
        ];
    }
}
