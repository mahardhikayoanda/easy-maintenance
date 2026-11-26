<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepTitle;

use App\Models\Housekeeping\Upkeep\UpkeepRecurrenceType;
use App\Models\Housekeeping\Upkeep\UpkeepTitle;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreUpkeepTitleService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $model = new UpkeepTitle();

        $model->site_id = $dto['site_id'];
        $model->upkeep_recurrence_type_id = $dto['upkeep_recurrence_type_id'] ?? null;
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

        $this->results['message'] = "Upkeep Title successfully stored";
        $this->results['data'] = $model;
    }

    public function prepare ($dto) {
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        $site = Site::find($dto['site_id']);
        $dto['site_name'] = $site->name;
        $dto['site_address'] = $site->address;

        if (isset($dto['upkeep_recurrence_type_uuid'])) {
            $dto['upkeep_recurrence_type_id'] = $this->findIdByUuid(UpkeepRecurrenceType::query(), $dto['upkeep_recurrence_type_uuid']);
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

            'upkeep_recurrence_type_id' => ['nullable', 'integer', new ExistsId(new UpkeepRecurrenceType())],
            'upkeep_recurrence_type_uuid' => ['required_without:upkeep_recurrence_type_id' , 'uuid', new ExistsUuid(new UpkeepRecurrenceType())],

            'title' => ['required'],
            'description' => ['nullable'],
            'weekly_recurrence_type' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'time' => ['required', 'date_format:H:i'],
        ];
    }

}
