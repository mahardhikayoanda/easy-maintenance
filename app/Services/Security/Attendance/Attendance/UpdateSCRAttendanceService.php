<?php

namespace App\Services\Security\Attendance\Attendance;

use App\Enums\Attendance\AttendanceType;
use App\Models\FileStorage;
use App\Models\Security\Attendance\Attendance;
use App\Models\User;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Validation\Rule;

class UpdateSCRAttendanceService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = Attendance::find($dto['attendance_id']);
        $model = $this->handleFileUpload($dto, $model);

        $model->security_id = $dto['security_id'] ?? $model->security_id;
        $model->photo_id = $dto['photo_id'] ?? $model->photo_id;
        $model->latitude = $dto['latitude'] ?? $model->latitude;
        $model->longitude = $dto['longitude'] ?? $model->longitude;
        $model->type = $dto['type'] ?? $model->type;
        $model->remark = $dto['remark'] ?? $model->remark;
        $model->timezone = $dto['timezone'] ?? $model->timezone;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Attendance successfully updated.';
    }

    public function prepare($dto)
    {
        if(isset($dto['attendance_uuid']))
            $dto['attendance_id'] = $this->findIdByUuid(Attendance::query(), $dto['attendance_uuid']);

        if(isset($dto['security_uuid']))
            $dto['security_id'] = $this->findIdByUuid(User::query(), $dto['security_uuid']);

        if(isset($dto['photo_uuid']))
            $dto['photo_id'] = $this->findIdByUuid(FileStorage::query(), $dto['photo_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'attendance_id' => ['nullable', 'integer', new ExistsId(new Attendance)],
            'attendance_uuid' => ['required_without:attendance_id', 'uuid', new ExistsUuid(new Attendance)],

            'security_id' => ['nullable', 'integer', new ExistsId(new User)],
            'security_uuid' => ['nullable', 'uuid', new ExistsUuid(new User)],

            'photo_id' => ['nullable', 'integer', new ExistsId(new FileStorage)],
            'photo_uuid' => ['nullable', 'uuid', new ExistsUuid(new FileStorage)],

            'latitude' => ['nullable', 'string'],
            'longitude' => ['nullable', 'string'],
            'type' => ['nullable', Rule::enum(AttendanceType::class)],
            'remark' => ['nullable', 'string'],
            'remove_photo' => ['nullable', 'boolean'],
            'timezone' => ['nullable', 'integer'],

            'version' => ['required', 'integer'],
        ];
    }

    private function handleFileUpload($dto, $model)
    {
        if(isset($dto['photo_id'])) {
            if(isset($model->photo_id) && $model->photo_id != $dto['photo_id']) {
                FileStorage::find($model->photo_id)->update([
                    'is_used' => false,
                ]);
            }

            FileStorage::find($dto['photo_id'])->update([
                'is_used' => true,
            ]);
        }

        if(isset($dto['remove_photo']) && $dto['remove_photo'])
            $model->photo_id = null;

        return $model;
    }
}
