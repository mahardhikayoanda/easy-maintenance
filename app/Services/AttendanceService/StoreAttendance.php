<?php
namespace App\Services\AttendanceService;

use App\Models\Attendance;
use App\Models\FileStorage;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreAttendance extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        if (isset($dto['selfie_in_id'])) {
            FileStorage::find($dto['selfie_in_id'])->update(['is_used'=>true]);
        }

        if (isset($dto['selfie_out_id'])) {
            FileStorage::find($dto['selfie_out_id'])->update(['is_used'=>true]);
        }

        $attendance = new Attendance;

        $attendance->user_id = $dto['user_id'];
        $attendance->absent_schedule = $dto['absent_schedule'] ?? null;

        $attendance->selfie_in_id = $dto['selfie_in_id'] ?? null;
        $attendance->absent_in = $dto['absent_in'] ?? null;
        $attendance->timezone_in = $dto['timezone_in'] ?? "+00:00";
        $attendance->lat_in = $dto['lat_in'] ?? null;
        $attendance->lng_in = $dto['lng_in'] ?? null;
        $attendance->current_location_in = $dto['current_location_in'] ?? null;

        $attendance->selfie_out_id = $dto['selfie_out_id'] ?? null;
        $attendance->absent_out = $dto['absent_out'] ?? null;
        $attendance->timezone_out = $dto['timezone_out'] ?? "+00:00";
        $attendance->lat_out = $dto['lat_out'] ?? null;
        $attendance->current_location_out = $dto['current_location_out'] ?? null;

        $this->prepareAuditActive($attendance);
        $this->prepareAuditInsert($attendance);
        $attendance->save();

        $this->results['data'] = $attendance;
        $this->results['message'] = "Attendance successfully stored";
    }


    public function prepare ($dto) {
        $dto['user_id'] = $this->findIdByUuid(User::query(), $dto['user_uuid']);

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
            "user_uuid" => ['required','uuid', new ExistsUuid('users')],
            'absent_schedule' => ['required'],

            "selfie_in_uuid" => ['required','uuid', new ExistsUuid('file_storages')],
            'absent_in' => ['nullable'],
            'timezone_in' => ['nullable'],
            'lat_in' => ['nullable'],
            'lng_in' => ['nullable'],

            "selfie_out_uuid" => ['required','uuid', new ExistsUuid('file_storages')],
            'absent_out' => ['nullable'],
            'timezone_out' => ['nullable'],
            'lat_out' => ['nullable'],
            'lng_out' => ['nullable'],
        ];
    }

}
