<?php

namespace App\Services\Housekeeping\MasterData\CheckUpTemplate;

use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\Housekeeping\MasterData\CheckUpTemplate;
use App\Models\Site;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetHSKCheckUpTemplateService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'updated_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = CheckUpTemplate::orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['search_param']) and $dto['search_param'] != '') {
            $model->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%');
        }

        if (isset($dto['site_uuid']) and $dto['site_uuid'] != '') {
            $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $model->where('site_id', $site_id);
        }

        if (isset($dto['area_location_uuid']) and $dto['area_location_uuid'] != '') {
            $area_location_id = $this->findIdByUuid(AreaLocation::query(), $dto['area_location_uuid']);
            $model->where('area_location_id', $area_location_id);
        }

        if (isset($dto['area_uuid']) and $dto['area_uuid'] != '') {
            $area_id = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
            $model->where('area_id', $area_id);
        }

        if (isset($dto['status']) and $dto['status'] != '') {
            $model->where('status', $dto['status']);
        }

        if (isset($dto['check_up_template_uuid']) and $dto['check_up_template_uuid'] != '') {
            $model->where('uuid', $dto['check_up_template_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = 'Check Up Template successfully fetched.';
        $this->results['data'] = $data;
    }
}
