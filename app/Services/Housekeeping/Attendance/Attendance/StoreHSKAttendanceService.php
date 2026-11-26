<?php

namespace App\Services\Housekeeping\Attendance\Attendance;

use App\Enums\Attendance\AttendanceType;
use App\Jobs\Attendance\HousekeepingAbsentOutIfItHasNotBeenAbsentFor24hours;
use App\Models\FileStorage;
use App\Models\Housekeeping\Attendance\Attendance;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Validation\Rule;

class StoreHSKAttendanceService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = new Attendance();
        $this->handleFileUpload($dto);

        $model->housekeeping_id = $dto['housekeeping_id'];
        $model->photo_id = $dto['photo_id'];
        $model->latitude = $dto['latitude'];
        $model->longitude = $dto['longitude'];
        $model->type = $dto['type'];
        $model->remark = $dto['remark'] ?? null;
        $model->timezone = $dto['timezone'] ?? 0;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        HousekeepingAbsentOutIfItHasNotBeenAbsentFor24hours::dispatch([
            "housekeeping_id" => $dto['housekeeping_id'],
            "photo_id" => $dto['photo_id'],
            "latitude" => $dto['latitude'],
            "longitude" => $dto['latitude'],
            "remark" => "auto check out",
            "timezone" => 7
        ])->delay(now()->addHours(23)->addMinutes(59));

        $this->results['data'] = $model;
        $this->results['message'] = 'Attendance successfully stored.';
    }

    public function prepare($dto)
    {
        if(isset($dto['housekeeping_uuid']))
            $dto['housekeeping_id'] = $this->findIdByUuid(User::query(), $dto['housekeeping_uuid']);

        if(isset($dto['photo_uuid']))
            $dto['photo_id'] = $this->findIdByUuid(FileStorage::query(), $dto['photo_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'housekeeping_id' => ['nullable', 'integer', new ExistsId(new User)],
            'housekeeping_uuid' => ['required_without:housekeeping_id', 'uuid', new ExistsUuid(new User)],

            'photo_id' => ['nullable', 'integer', new ExistsId(new FileStorage)],
            'photo_uuid' => ['required_without:photo_id', 'uuid', new ExistsUuid(new FileStorage)],

            'latitude' => ['required', 'string'],
            'longitude' => ['required', 'string'],
            'type' => ['required', Rule::enum(AttendanceType::class)],
            'remark' => ['nullable', 'string'],
            'timezone' => ['nullable', 'integer'],
        ];
    }

    private function handleFileUpload($dto)
    {
        if(isset($dto['photo_id'])){
            FileStorage::find($dto['photo_id'])->update([
                'is_used' => true,
            ]);
        }
    }
}
