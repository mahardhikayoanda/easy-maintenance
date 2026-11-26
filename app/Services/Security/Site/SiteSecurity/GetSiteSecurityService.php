<?php

namespace App\Services\Security\Site\SiteSecurity;

use App\Models\Security\Site\SiteSecurity;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetSiteSecurityService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = SiteSecurity::orderBy('site_id','asc')
        ->orderBy('security_id', 'ASC')
        ->orderBy('site_id', 'ASC');

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereHas('site', function ($q) use ($dto) {
                $q->whereIn('id', $dto['site_id_in']);
            });
        }

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['site_id']) and $dto['site_id'] != '') {
            $model->where('site_id', $dto['site_id']);
        }

        if (isset($dto['site_security_id']) and $dto['site_security_id'] != '') {
            $model->where('security_id', $dto['site_security_id']);
        }

        if (isset($dto['with_pagination'])) {
            $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
            $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
        }

        $data = $model->get();

        $this->results['message'] = "Site Security successfully fetched";
        $this->results['data'] = $data;
    }

    public function prepare($dto)
    {
        if(isset($dto['site_uuid']))
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);

        if(isset($dto['site_security_uuid']))
            $dto['site_security_id'] = $this->findIdByUuid(User::query(), $dto['site_security_uuid']);

        return $dto;
    }
}
