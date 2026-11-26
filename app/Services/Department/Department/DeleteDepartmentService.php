<?php

namespace App\Services\Department\Department;

use App\Models\Department\Department;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteDepartmentService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = Department::find($dto['department_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = "Department successfully deleted";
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

            'version' => ['required', 'integer'],
        ];
    }
}
