<?php
namespace App\Services\Security\Patrol\PatrolRecurrenceType;

use App\Models\Security\Patrol\PatrolRecurrenceType;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetPatrolRecurrenceTypeService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = PatrolRecurrenceType::where('deleted_at',null);

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['patrol_recurrence_type_uuid']) and $dto['patrol_recurrence_type_uuid'] != '') {
            $model->where( 'uuid', $dto['patrol_recurrence_type_uuid'] );
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Patrol recurrence type successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
