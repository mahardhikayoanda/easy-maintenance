<?php
namespace App\Services\AttendanceService;

use App\Models\Attendance;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteAttendance extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $attendance = Attendance::find($dto['attendance_id']);

        $this->results['message'] = "Attendance successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($attendance, $dto);
    }

    public function prepare ($dto) {
        $dto['attendance_id'] = $this->findIdByUuid(Attendance::query(), $dto['attendance_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'attendance_uuid' => ['required', 'uuid', new ExistsUuid('attendances')]
        ];
    }

}
