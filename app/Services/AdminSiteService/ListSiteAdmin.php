<?php
namespace App\Services\AdminSiteService;

use App\Models\AdminIsInChargeOfSite;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ListSiteAdmin extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = AdminIsInChargeOfSite::with('admin','site');

        $model->whereHas('admin', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['admin_uuid'])) {
                $admin_id = $this->findIdByUuid(User::query(), $dto['admin_uuid']);
                $q->where('id', $admin_id);
            }
        });

        $model->whereHas('site', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['site_uuid'])) {
                $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
                $q->where('id', $site_id);
            }
        });


        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereIn('site_id', $dto['site_id_in']);
        }

        if (isset($dto['with_pagination'])) {
            $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
            $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
        }

        $data = $model->get();

        $this->results['message'] = "Site admin successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
