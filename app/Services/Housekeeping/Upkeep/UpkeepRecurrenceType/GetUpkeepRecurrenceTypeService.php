<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepRecurrenceType;

use App\Models\Housekeeping\Upkeep\UpkeepRecurrenceType;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetUpkeepRecurrenceTypeService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = UpkeepRecurrenceType::where('deleted_at',null);

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['upkeep_recurrence_type_uuid']) and $dto['upkeep_recurrence_type_uuid'] != '') {
            $model->where( 'uuid', $dto['upkeep_recurrence_type_uuid'] );
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Upkeep recurrence type successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
