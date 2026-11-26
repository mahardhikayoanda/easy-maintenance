<?php

namespace App\Services\UserService;

use App\Models\Hotel;
use App\Models\Role;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetUser extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = User::where('deleted_at',null)->with('userRole.role');

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('email','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('phone_number','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['user_id_in'])) {
            $model->whereIn('id',$dto['user_id_in']);
        }

        if (isset($dto['role_id_not_in'])) {
            $model->whereHas('userRole', function ($q) use ($dto) {
                $q->whereNotIn('role_id',$dto['role_id_not_in']);
            });
        }

        if (isset($dto['role_id_in'])) {
            $model->whereHas('userRole', function ($q) use ($dto) {
                $q->whereIn('role_id',$dto['role_id_in']);
            });
        }

        //Security have area filter
        if (isset($dto['security_have_area']) and $dto['security_have_area'] == false) {
            $model->whereDoesntHave('areaSecurity');
        }

        if (isset($dto['area_location_security_id_in'])) {
            $area_location_security_ids = $dto['area_location_security_id_in'];

            $model->whereHas('areaLocationSecurity', function ($query) use ($area_location_security_ids) {
                $query->whereIn('area_location_id', $area_location_security_ids);
            });
        }

        if (isset($dto['area_security_id_not_in'])) {
            $area_security_id_exclude = $dto['area_security_id_not_in'];

            $model->whereDoesntHave('areaSecurity', function ($query) use ($area_security_id_exclude) {
                $query->where('area_id', $area_security_id_exclude);
            });
        }

        //Housekeeping have area filter
        if (isset($dto['housekeeping_have_area']) and $dto['housekeeping_have_area'] == false) {
            $model->whereDoesntHave('areaHousekeeping');
        }

        if (isset($dto['area_location_housekeeping_id_in'])) {
            $area_location_housekeeping_ids = $dto['area_location_housekeeping_id_in'];

            $model->whereHas('areaLocationHousekeeping', function ($query) use ($area_location_housekeeping_ids) {
                $query->whereIn('area_location_id', $area_location_housekeeping_ids);
            });
        }

        if (isset($dto['area_housekeeping_id_not_in'])) {
            $area_housekeeping_id_exclude = $dto['area_housekeeping_id_not_in'];

            $model->whereDoesntHave('areaHousekeeping', function ($query) use ($area_housekeeping_id_exclude) {
                $query->where('area_id', $area_housekeeping_id_exclude);
            });
        }

        if (isset($dto['role_uuid'])) {
            $model->whereHas('userRole', function ($q) use ($dto) {
                $role_id = $this->findIdByUuid(Role::query(), $dto['role_uuid']);
                $q->where('role_id',$role_id);
            });
        }

        if (isset($dto['user_uuid']) and $dto['user_uuid'] != '') {
            $model->where('uuid', $dto['user_uuid']);
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }


        $this->results['message'] = "User successfully fetched";
        $this->results['data'] = $data;
    }

    public function rules ($dto) {
        return [
            'user_uuid' => ['nullable', 'uuid', new ExistsUuid('users')]
        ];
    }

}
