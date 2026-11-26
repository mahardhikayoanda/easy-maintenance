<?php
namespace App\Services\AttendanceService;

use App\Helpers\DateTime;
use App\Models\Attendance;
use App\Models\FileStorage;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\DB;

class GetAttendanceForTechnician extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $data = DB::select("select DISTINCT user_id, to_timestamp(absent_schedule)::date as date from attendances a where deleted_at is null and absent_schedule BETWEEN ? and (? + 86400) and user_id = ? order by to_timestamp(absent_schedule)::date asc",[$dto['start'],$dto['end'],$dto['user_id']]);

        $data = collect($data)->transform(function ($dt) {
            $dt->attendance_detail = DB::select('select absent_in,current_location_in,absent_out,current_location_out from attendances where deleted_at is null and to_timestamp(absent_schedule)::date = ?::date and user_id = ? order by absent_in',[$dt->date, $dt->user_id]);
            $dt->user = User::find($dt->user_id);
            unset($dt->user_id);
            $total_time = 0;
            foreach ($dt->attendance_detail as $attendance_detail) {
                if ($attendance_detail->absent_out!=null) {
                    $total_time += ($attendance_detail->absent_out - $attendance_detail->absent_in);
                }
            }
            $dt->total_time = gmdate("H:i", $total_time);
            return $dt;
        });

        $this->results['message'] = "Attendance successfully fetch";
        $this->results['data'] = $data;
    }


    public function prepare ($dto) {
        $dto['user_id'] = $this->findIdByUuid(User::query(), $dto['user_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'user_uuid' => ['required', 'uuid', new ExistsUuid('users')],
            'start' => ['required', 'numeric'],
            'end' => ['required', 'numeric']
        ];
    }

}
