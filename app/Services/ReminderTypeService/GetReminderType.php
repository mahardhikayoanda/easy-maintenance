<?php
namespace App\Services\ReminderTypeService;

use App\Models\ReminderType;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetReminderType extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = ReminderType::where('deleted_at',null)->orderBy('number','asc');

        if (isset($dto['reminder_type_uuid']) and $dto['reminder_type_uuid'] != '') {
            $model->where('uuid', $dto['role_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }
            $data = $model->get();
        }

        $this->results['message'] = "Reminder type successfully fetched";
        $this->results['data'] = $data;
    }

}
