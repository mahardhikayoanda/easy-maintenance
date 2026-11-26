<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepScheduleArea;

use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetUpkeepScheduleAreaService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'updated_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = UpkeepScheduleArea::orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['search_param']) and $dto['search_param'] != null) {
            $model->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%');
        }

        if (isset($dto['upkeep_schedule_uuid']) and $dto['upkeep_schedule_uuid'] != '') {
            // First get the upkeep schedule ID from UUID
            $upkeep_schedule = \App\Models\Housekeeping\Upkeep\UpkeepSchedule::where('uuid', $dto['upkeep_schedule_uuid'])->first();
            if ($upkeep_schedule) {
                $model->where('upkeep_schedule_id', $upkeep_schedule->id);
            }
        }

        if (isset($dto['upkeep_schedule_area_uuid']) and $dto['upkeep_schedule_area_uuid'] != '') {
            $model->where('uuid', $dto['upkeep_schedule_area_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = 'Upkeep Schedule Area successfully fetched.';
        $this->results['data'] = $data;
    }
}
