<?php
namespace App\Services\AttendanceService;

use App\Models\Attendance;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetAttendanceListPerTechnician extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $data = Attendance::where('absent_schedule','>=', $dto['start'])
        ->where('absent_schedule','<=', $dto['end'])
        ->where('user_id',$dto['user_id'])
        ->where('absent_in','!=',null)
        ->where('deleted_at',null)
        ->orderBy('absent_schedule','asc')
        ->get();

        $this->results['message'] = "Attendance successfully fetched";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        $dto['user_id'] = $this->findIdByUuid(User::query(), $dto['user_uuid']);
        return $dto;
    }

}
