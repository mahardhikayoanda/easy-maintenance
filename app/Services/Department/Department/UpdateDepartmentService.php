<?php

namespace App\Services\Department\Department;

use App\Models\Department\Department;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateDepartmentService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = Department::find($dto['department_id']);

        $model->name = $dto['name'] ?? $model->name;
        $model->code = $dto['code'] ?? $model->code;
        $model->description = $dto['description'] ?? $model->description;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = "Department successfully updated";
    }

    public function prepare($dto)
    {
        if(isset($dto['department_uuid']))
            $dto['department_id'] = $this->findIdByUuid(Department::query(), $dto['department_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'department_id' => ['nullable', 'integer', new ExistsId(new Department)],
            'department_uuid' => ['required_without:department_id', 'uuid', new ExistsUuid(new Department)],

            'name' => ['nullable', 'string', new UniqueData('dp_departments', 'name', $dto['department_id'] ?? $dto['department_uuid'])],
            'code' => ['nullable', 'string', new UniqueData('dp_departments', 'code', $dto['department_id'] ?? $dto['department_uuid'])],
            'description' => ['nullable', 'string'],
            
            'version' => ['required', 'integer'],
        ];
    }
}
