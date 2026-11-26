<?php
namespace App\Services\MaintenanceTitleService;

use App\Models\MaintenanceRecurrenceType;
use App\Models\MaintenanceTitle;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateMaintenanceTitle extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $model = MaintenanceTitle::find($dto['maintenance_title_id']);

        $model->site_id = $dto['site_id'] ?? $model->site_id;
        $model->manager_id = $dto['manager_id'] ?? $model->manager_id;
        $model->maintenance_recurrence_type_id = $dto['maintenance_recurrence_type_id'] ?? $model->maintenance_recurrence_type_id;
        $model->title = $dto['title'] ?? $model->title;
        $model->description = $dto['description'] ?? $model->description;
        $model->site_name = $dto['site_name'] ?? $model->site_name;
        $model->site_address = $dto['site_address'] ?? $model->site_address;
        $model->weekly_recurrence_type = $dto['weekly_recurrence_type'] ?? $model->weekly_recurrence_type;
        $model->start_date = $dto['start_date'] ?? $model->start_date;
        $model->end_date = $dto['end_date'] ?? $model->end_date;
        $model->time = $dto['time'] ?? $model->time;

        $this->prepareAuditUpdate($model);
        $model->save();

        $this->results['message'] = "Maintenance title successfully updated";
        $this->results['data'] = $model;
    }

    public function prepare ($dto) {
        $dto['maintenance_title_id'] = $this->findIdByUuid(MaintenanceTitle::query(), $dto['maintenance_asset_handling_type_uuid']);

        if (isset($dto['site_uuid'])) {
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $site = Site::find($dto['site_id']);
            $dto['site_name'] = $site->name;
            $dto['site_address'] = $site->address;
        }
        
        if (isset($dto['manager_uuid'])) {
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        if (isset($dto['maintenance_recurrence_type_uuid'])) {
            $dto['maintenance_recurrence_type_id'] = $this->findIdByUuid(MaintenanceRecurrenceType::query(), $dto['maintenance_recurrence_type_uuid']);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_type_uuid' => ['nullable' , 'uuid', new ExistsUuid('maintenance_types')],
            'maintenance_recurrence_uuid' => ['nullable' , 'uuid', new ExistsUuid('maintenance_recurrence_types')],
            'site_uuid' => ['nullable' , 'uuid', new ExistsUuid('sites')],
            'manager_uuid' => ['nullable' , 'uuid', new ExistsUuid('users')],
            'title' => ['nullable'],
            'description' => ['nullable'],
            'recurrence_type' => ['nullable'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'time' => ['required', 'date_format:H:i'],
        ];
    }

}
