<?php
namespace App\Services\MaintenanceTitleService;

use App\Models\MaintenanceRecurrenceType;
use App\Models\MaintenanceTitle;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreMaintenanceTitle extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $model = new MaintenanceTitle;

        $model->site_id = $dto['site_id'];
        $model->maintenance_recurrence_type_id = $dto['maintenance_recurrence_type_id'] ?? null;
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

        $this->results['message'] = "Maintenance title successfully stored";
        $this->results['data'] = $model;
    }

    public function prepare ($dto) {
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        $site = Site::find($dto['site_id']);
        $dto['site_name'] = $site->name;
        $dto['site_address'] = $site->address;

        if (isset($dto['maintenance_recurrence_type_uuid'])) {
            $dto['maintenance_recurrence_type_id'] = $this->findIdByUuid(MaintenanceRecurrenceType::query(), $dto['maintenance_recurrence_type_uuid']);
        }
        
        if (isset($dto['manager_uuid'])) {
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_uuid' => ['required' , 'uuid', new ExistsUuid('sites')],
            'manager_uuid' => ['nullable' , 'uuid', new ExistsUuid('users')],
            'maintenance_recurrence_type_uuid' => ['required' , 'uuid', new ExistsUuid('maintenance_recurrence_types')],
            'title' => ['required'],
            'description' => ['nullable'],
            'weekly_recurrence_type' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'time' => ['required', 'date_format:H:i'],
        ];
    }

}
