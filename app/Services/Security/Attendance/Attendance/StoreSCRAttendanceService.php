<?php

namespace App\Services\Security\Attendance\Attendance;

use App\Enums\Attendance\AttendanceType;
use App\Jobs\Attendance\SecurityAbsentOutIfItHasNotBeenAbsentFor24hours;
use App\Models\FileStorage;
use App\Models\Security\Attendance\Attendance;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Validation\Rule;

class StoreSCRAttendanceService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = new Attendance;
        $this->handleFileUpload($dto);

        $model->security_id = $dto['security_id'];
        $model->photo_id = $dto['photo_id'];
        $model->latitude = $dto['latitude'];
        $model->longitude = $dto['longitude'];
        $model->type = $dto['type'];
        $model->remark = $dto['remark'] ?? null;
        $model->timezone = $dto['timezone'] ?? 0;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        SecurityAbsentOutIfItHasNotBeenAbsentFor24hours::dispatch([
            "security_id" => $dto['security_id'],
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
        if(isset($dto['security_uuid']))
            $dto['security_id'] = $this->findIdByUuid(User::query(), $dto['security_uuid']);

        if(isset($dto['photo_uuid']))
            $dto['photo_id'] = $this->findIdByUuid(FileStorage::query(), $dto['photo_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'security_id' => ['nullable', 'integer', new ExistsId(new User)],
            'security_uuid' => ['required_without:security_id', 'uuid', new ExistsUuid(new User)],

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
