<?php

namespace App\Services\Department\Department;

use App\Models\Department\Department;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreDepartmentService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = new Department;

        $model->name = $dto['name'];
        $model->code = $dto['code'];
        $model->description = $dto['description'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = "Department successfully stored";
    }

    public function prepare($dto)
    {
        return $dto;
    }

    public function rules($dto)
    {
        return [
            'name' => ['required', 'string', new UniqueData('dp_departments', 'name')],
            'code' => ['required', 'string', new UniqueData('dp_departments', 'code')],
            'description' => ['nullable', 'string'],
        ];
    }
}
