<?php
namespace App\Services\Security\Patrol\PatrolTitle;

use App\Models\Security\Patrol\PatrolRecurrenceType;
use App\Models\Security\Patrol\PatrolTitle;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StorePatrolTitleService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $model = new PatrolTitle();

        $model->site_id = $dto['site_id'];
        $model->patrol_recurrence_type_id = $dto['patrol_recurrence_type_id'] ?? null;
        $model->manager_id = $dto['manager_id'] ?? null;
        $model->title = $dto['title'];
        $model->description = $dto['description'] ?? null;
        $model->site_name = $dto['site_name'];
        $model->site_address = $dto['site_address'];
        $model->weekly_recurrence_type = $dto['weekly_recurrence_type'] ?? null;
        $model->start_date = $dto['start_date'];
        $model->end_date = $dto['end_date'];
        $model->time = $dto['time'];

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['message'] = "Patrol Title successfully stored";
        $this->results['data'] = $model;
    }

    public function prepare ($dto) {
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        $site = Site::find($dto['site_id']);
        $dto['site_name'] = $site->name;
        $dto['site_address'] = $site->address;

        if (isset($dto['patrol_recurrence_type_uuid'])) {
            $dto['patrol_recurrence_type_id'] = $this->findIdByUuid(PatrolRecurrenceType::query(), $dto['patrol_recurrence_type_uuid']);
        }
        
        if (isset($dto['manager_uuid'])) {
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_id' => ['nullable', 'integer', new ExistsId(new Site())],
            'site_uuid' => ['required_without:site_id', 'uuid', new ExistsUuid(new Site())],

            'manager_id' => ['nullable', 'integer', new ExistsId(new User())],
            'manager_uuid' => ['required_without:manager_id' , 'uuid', new ExistsUuid(new User())],

            'patrol_recurrence_type_id' => ['nullable', 'integer', new ExistsId(new PatrolRecurrenceType())],
            'patrol_recurrence_type_uuid' => ['required_without:patrol_recurrence_type_id' , 'uuid', new ExistsUuid(new PatrolRecurrenceType())],

            'title' => ['required'],
            'description' => ['nullable'],
            'weekly_recurrence_type' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'time' => ['required', 'date_format:H:i'],
        ];
    }

}
