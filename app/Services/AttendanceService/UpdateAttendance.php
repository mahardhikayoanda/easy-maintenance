<?php
namespace App\Services\AttendanceService;

use App\Models\Attendance;
use App\Models\FileStorage;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateAttendance extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $attendance = Attendance::find($dto['attendance_id']);

        if (isset($dto['selfie_in_id'])) {
            if ($attendance->selfie_in_id != null) {
                FileStorage::find($attendance->selfie_in_id)->update(['is_used'=>false]);
            }
            FileStorage::find($dto['selfie_in_id'])->update(['is_used'=>true]);
        }

        if (isset($dto['selfie_out_id'])) {
            if ($attendance->selfie_out_id != null) {
                FileStorage::find($attendance->selfie_out_id)->update(['is_used'=>false]);
            }
            FileStorage::find($dto['selfie_out_id'])->update(['is_used'=>true]);
        }

        $attendance->user_id =  $dto['user_id'] ?? $attendance->user_id;
        $attendance->absent_schedule =  $dto['absent_schedule'] ?? $attendance->absent_schedule;

        $attendance->selfie_in_id =  $dto['selfie_in_id'] ?? $attendance->selfie_in_id;
        $attendance->absent_in =  $dto['absent_in'] ?? $attendance->absent_in;
        $attendance->timezone_in =  $dto['timezone_in'] ?? $attendance->timezone_in;
        $attendance->lat_in =  $dto['lat_in'] ?? $attendance->lat_in;
        $attendance->lng_in =  $dto['lng_in'] ?? $attendance->lng_in;
        $attendance->current_location_in = $dto['current_location_in'] ?? $attendance->current_location_in;

        $attendance->selfie_out_id =  $dto['selfie_out_id'] ?? $attendance->selfie_out_id;
        $attendance->absent_out =  $dto['absent_out'] ?? $attendance->absent_out;
        $attendance->timezone_out =  $dto['timezone_out'] ?? $attendance->timezone_out;
        $attendance->lat_out =  $dto['lat_out'] ?? $attendance->lat_out;
        $attendance->lng_out =  $dto['lng_out'] ?? $attendance->lng_out;
        $attendance->current_location_out = $dto['current_location_out'] ?? $attendance->current_location_out;

        $this->prepareAuditUpdate($attendance);
        $attendance->save();

        $this->results['data'] = $attendance;
        $this->results['message'] = "Attendance successfully stored";
    }


    public function prepare ($dto) {

        $dto['attendance_id'] = $this->findIdByUuid(Attendance::query(), $dto['attendance_uuid']);
        if (isset($dto['user_uuid'])) {
            $dto['user_id'] = $this->findIdByUuid(User::query(), $dto['user_uuid']);
        }

        if (isset($dto['selfie_in_uuid'])) {
            $dto['selfie_in_id'] = $this->findIdByUuid(FileStorage::query(), $dto['selfie_in_uuid']);
        }

        if (isset($dto['selfie_out_uuid'])) {
            $dto['selfie_out_id'] = $this->findIdByUuid(FileStorage::query(), $dto['selfie_out_uuid']);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            "attendance_uuid" => ['required','uuid', new ExistsUuid('users')],
            "user_uuid" => ['nullable','uuid', new ExistsUuid('users')],
            'absent_schedule' => ['nullable'],

            "selfie_in_uuid" => ['nullable','uuid', new ExistsUuid('file_storages')],
            'absent_in' => ['nullable'],
            'timezone_in' => ['nullable'],
            'lat_in' => ['nullable'],
            'lng_in' => ['nullable'],

            "selfie_out_uuid" => ['nullable','uuid', new ExistsUuid('file_storages')],
            'absent_out' => ['nullable'],
            'timezone_out' => ['nullable'],
            'lat_out' => ['nullable'],
            'lng_out' => ['nullable'],
        ];
    }

}
