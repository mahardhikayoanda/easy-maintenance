<?php
namespace App\Services\AttendanceService;

use App\Jobs\Attendance\AbsentOutifItHasNotBeenAbsentFor24hours;
use App\Models\Attendance;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DoAbsent extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $day_to_second = 86400;

        $find_user_checkin = Attendance::where('deleted_at',null)
        ->where('user_id',$dto['user_id'])
        ->where('absent_in', '!=',null)
        ->where('absent_out',null)
        ->where('absent_in','>=', now()->timestamp - $day_to_second )
        ->first();

        if ($find_user_checkin != null) {
            $message = "Berhasil absen keluar";

            app('UpdateAttendance')->execute([
                "attendance_uuid" => $find_user_checkin->uuid,
                "selfie_out_uuid" => $dto['selfie_uuid'],
                'absent_out' => now()->timestamp,
                'timezone_out' => $dto['timezone'],
                'lat_out' => $dto['lat'],
                'lng_out' => $dto['lng'],
                'current_location_out' => $dto['current_location'],
            ],true);

        } else {
            $message = "Berhasil absen masuk";

            $check_user_absence = Attendance::where('deleted_at',null)
            ->where('user_id',$dto['user_id'])
            ->where('absent_in',null)
            ->where('absent_out',null)
            ->where('created_at','>=', now()->timestamp - $day_to_second )
            ->orderBy('id','desc')
            ->first();
            if ($check_user_absence != null) {
                $attendance = app('UpdateAttendance')->execute([
                    "attendance_uuid" => $check_user_absence->uuid,
                    "selfie_in_uuid" => $dto['selfie_uuid'],
                    'absent_in' => now()->timestamp,
                    'timezone_in' => $dto['timezone'],
                    'lat_in' => $dto['lat'],
                    'lng_in' => $dto['lng'],
                    'current_location_in' => $dto['current_location'],
                ],true);
            } else {
                $attendance = app('StoreAttendance')->execute([
                    'user_uuid' => $dto['user_uuid'],
                    "absent_schedule" => now()->timestamp,
                    "selfie_in_uuid" => $dto['selfie_uuid'],
                    'absent_in' => now()->timestamp,
                    'timezone_in' => $dto['timezone'],
                    'lat_in' => $dto['lat'],
                    'lng_in' => $dto['lng'],
                    'current_location_in' => $dto['current_location'],
                ],true);
            }

            AbsentOutifItHasNotBeenAbsentFor24hours::dispatch([
                'attendance_uuid' => $attendance['data']->uuid,
                "selfie_uuid" => $dto['selfie_uuid'],
                'timezone' => $dto['timezone'],
                'lat' => $dto['lat'],
                'lng' => $dto['lng'],
                'current_location' => $dto['current_location'],
            ])->delay(now()->addHours(23)->addMinutes(59));
        }

        $this->results['data'] = [];
        $this->results['message'] = $message;
    }


    public function prepare ($dto) {
        $dto['user_id'] = $this->findIdByUuid(User::query(), $dto['user_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            "user_uuid" => ['required','uuid', new ExistsUuid('users')],
            "selfie_uuid" => ['required','uuid', new ExistsUuid('file_storages')],
            'timezone' => ['required'],
            'lat' => ['required'],
            'lng' => ['required'],
        ];
    }

}
