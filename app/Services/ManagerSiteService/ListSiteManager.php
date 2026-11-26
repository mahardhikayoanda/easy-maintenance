<?php
namespace App\Services\ManagerSiteService;

use App\Models\AssetCategory;
use App\Models\ManagerIsInChargeOfSite;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use PhpParser\Node\Expr\Cast\Object_;

class ListSiteManager extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = ManagerIsInChargeOfSite::with('manager','site')->orderBy('site_id','asc')
        ->orderBy('manager_id', 'ASC')
        ->orderBy('site_id', 'ASC');

        $model->whereHas('manager', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['manager_uuid'])) {
                $manager_id = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
                $q->where('id', $manager_id);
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
        // $data = $model->get()->unique(function (Object $item) {
        //     return $item->manager_id.$item->site_id;
        // });

        $this->results['message'] = "Site manager successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
