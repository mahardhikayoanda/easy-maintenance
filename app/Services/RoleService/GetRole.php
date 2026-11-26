<?php
namespace App\Services\RoleService;

use App\Models\Role;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetRole extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = Role::where('deleted_at',null);

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('description','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['with_role_permission'])) {
            $model->with('rolePermission.permission');
        }

        if (isset($dto['role_uuid']) and $dto['role_uuid'] != '') {
            $model->where('uuid', $dto['role_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }
            $data = $model->get();
        }

        $this->results['message'] = "Role successfully fetched";
        $this->results['data'] = $data;
    }

}
