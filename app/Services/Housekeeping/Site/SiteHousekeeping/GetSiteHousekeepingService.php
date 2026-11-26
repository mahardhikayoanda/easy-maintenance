<?php

namespace App\Services\Housekeeping\Site\SiteHousekeeping;

use App\Models\Housekeeping\Site\SiteHousekeeping;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetSiteHousekeepingService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = SiteHousekeeping::orderBy('site_id','asc')
        ->orderBy('housekeeping_id', 'ASC')
        ->orderBy('site_id', 'ASC');

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['housekeeping_uuid']) and $dto['housekeeping_uuid'] != '') {
            $model->where('housekeeping_id', $dto['housekeeping_id']);
        }

        if (isset($dto['site_id']) and $dto['site_id'] != '') {
            $model->where('site_id', $dto['site_id']);
        }

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereIn('site_id', $dto['site_id_in']);
        }

        if (isset($dto['with_pagination'])) {
            $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
            $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
        }

        $data = $model->get();

        $this->results['message'] = "Site Housekeeping successfully fetched";
        $this->results['data'] = $data;
    }

    public function prepare($dto)
    {
        if(isset($dto['site_uuid']))
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);

        if(isset($dto['housekeeping_uuid']))
            $dto['housekeeping_id'] = $this->findIdByUuid(User::query(), $dto['housekeeping_uuid']);

        return $dto;
    }
}
