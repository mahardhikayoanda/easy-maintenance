<?php
namespace App\Services\MaintenanceTitleService;

use App\Models\MaintenanceRecurrenceType;
use App\Models\MaintenanceTitle;
use App\Models\Site;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetMaintenanceTitle extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'created_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = MaintenanceTitle::where('deleted_at',null)->with('site', 'manager');

        $model->orderBy($dto['sort_by'],$dto['sort_type']);

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('title','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('description','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['site_uuid']) and $dto['site_uuid'] != '') {
            $model->where('site_id', $this->findIdByUuid(Site::query(), $dto['site_uuid']));
        }

        if (isset($dto['maintenance_recurrence_type_uuid']) and $dto['maintenance_recurrence_type_uuid'] != '') {
            $model->where('maintenance_recurrence_type_id', $this->findIdByUuid(MaintenanceRecurrenceType::query(), $dto['maintenance_recurrence_type_uuid']));
        }

        if (isset($dto['maintenance_title_uuid']) and $dto['maintenance_title_uuid'] != '') {
            $model->where( 'uuid', $dto['maintenance_title_uuid'] );
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Maintenance title successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
