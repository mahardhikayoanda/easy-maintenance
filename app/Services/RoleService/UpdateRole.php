<?php
namespace App\Services\RoleService;

use App\Exceptions\CustomException;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\Role;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;

class UpdateRole extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        $role = Role::find($dto['role_id']);

        if ($role->is_editable == false)
        throw new CustomException('Role ini tidak bisa diedit', 400);

        $role->name = $dto['name'] ?? $role->name;
        $role->code = $dto['code'] ?? $role->code;
        $role->description = $dto['description'] ?? $role->description;
        $role->is_editable = $dto['is_editable'] ?? $role->is_editable;

        $this->prepareAuditUpdate($role);
        $role->save();

        $this->results['data'] = $role;
        $this->results['message'] = "Role successfully updated";
    }

    public function prepare ($dto) {
        $dto['role_id'] = $this->findIdByUuid(Role::query(), $dto['role_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'role_uuid' => ['required','uuid', new ExistsUuid('roles')],
            'name' => ['required', new UniqueData('roles','name',$dto['role_uuid'])],
            'code' => ['nullable', new UniqueData('roles','code',$dto['role_uuid'])],
            'is_editable' => ['nullable', 'boolean']
        ];
    }

}
