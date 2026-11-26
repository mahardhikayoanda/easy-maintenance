<?php

namespace App\Services\Housekeeping\Attendance\Attendance;

use App\Models\Housekeeping\Attendance\Attendance;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class GetHSKAttendanceService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'updated_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = Attendance::orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        // if (isset($dto['search_param']) and $dto['search_param'] != null) {
        //     $model->where('name','ILIKE','%'.$dto['search_param'].'%');
        // }

        if (isset($dto['housekeeping_id']) or isset($dto['housekeeping_uuid'])) {
            $housekeeping_id = $dto['housekeeping_id'] ?? $this->findIdByUuid(User::query(), $dto['housekeeping_uuid']);
            $model->where('housekeeping_id', $housekeeping_id);
        }

        if (isset($dto['date'])) {
            $start_day = Carbon::parse($dto['date'])->startOfDay()->format('U');
            $end_day = Carbon::parse($dto['date'])->endOfDay()->format('U');
            $model->whereBetween('created_at', [$start_day, $end_day]);
        }

        if (isset($dto['attendance_uuid']) and $dto['attendance_uuid'] != '') {
            $model->where('uuid', $dto['attendance_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = 'Attendance successfully fetched.';
        $this->results['data'] = $data;
    }
}
