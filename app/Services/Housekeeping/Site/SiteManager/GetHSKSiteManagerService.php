<?php

namespace App\Services\Housekeeping\Site\SiteManager;

use App\Models\Housekeeping\Site\SiteManager;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetHSKSiteManagerService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = SiteManager::orderBy('site_id','asc')
        ->orderBy('manager_id', 'ASC')
        ->orderBy('site_id', 'ASC');
                
        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if  (isset($dto['site_id']) and $dto['site_id'] != '') {
            $model->where('site_id', $dto['site_id']);
        }

        if (isset($dto['site_manager_id']) and $dto['site_manager_id'] != '') {
            $model->where('manager_id', $dto['site_manager_id']);
        }

        if (isset($dto['with_pagination'])) {
            $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
            $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
        }

        $data = $model->get();

        $this->results['message'] = "Site Manager successfully fetched";
        $this->results['data'] = $data;
    }

    public function prepare($dto)
    {
        if(isset($dto['site_uuid']))
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);

        if(isset($dto['site_manager_uuid']))
            $dto['site_manager_id'] = $this->findIdByUuid(User::query(), $dto['site_manager_uuid']);

        return $dto;
    }
}
