<?php
namespace App\Services\MaintenanceRecurrenceTypeService;

use App\Models\MaintenanceRecurrenceType;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetMaintenanceRecurrenceType extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = MaintenanceRecurrenceType::where('deleted_at',null);

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['maintenance_recurrence_type_uuid']) and $dto['maintenance_recurrence_type_uuid'] != '') {
            $model->where( 'uuid', $dto['maintenance_recurrence_type_uuid'] );
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Maintenance recurrence type successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
