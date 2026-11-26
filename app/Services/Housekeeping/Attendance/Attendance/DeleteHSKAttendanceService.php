<?php

namespace App\Services\Housekeeping\Attendance\Attendance;

use App\Models\Housekeeping\Attendance\Attendance;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteHSKAttendanceService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = Attendance::find($dto['attendance_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Attendance successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['attendance_uuid']))
            $dto['attendance_id'] = $this->findIdByUuid(Attendance::query(), $dto['attendance_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'attendance_id' => ['nullable', 'integer', new ExistsId(new Attendance)],
            'attendance_uuid' => ['required_without:attendance_id', 'uuid', new ExistsUuid(new Attendance)],

            'version' => ['required', 'integer'],
        ];
    }
}
