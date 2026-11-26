<?php
namespace App\Services\SiteService;

use App\Models\Site;
use App\Models\SiteCategory;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetSite extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = Site::where('deleted_at',null)->with('siteCategory','photo')->orderBy('name','asc');

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('address','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereIn('id', $dto['site_id_in']);
        }

        if (isset($dto['site_category_uuid'])) {
            $site_category_id = $this->findIdByUuid(SiteCategory::query(), $dto['site_category_uuid']);
            $model->where('site_category_id',$site_category_id);
        }

        if (isset($dto['site_uuid']) and $dto['site_uuid'] != '') {
            $model->where( 'uuid', $dto['site_uuid'] );
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Site successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
