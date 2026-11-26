<?php

namespace App\Services\Security\MasterData\Area;

use App\Models\Area as EngineeringArea;
use App\Models\Security\MasterData\Area;
use App\Models\Security\MasterData\AreaLocation;
use App\Models\Site;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetSCRAreaService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'updated_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = Area::orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['site_uuid']) and $dto['site_uuid'] != '') {
            $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $model->whereHas('areaLocation', function ($dt) use ($site_id) {
                $dt->where('site_id', $site_id);
            });
        }

        if (isset($dto['area_id_exclude']) and is_array($dto['area_id_exclude'])) {
            $model->whereNotIn('id', $dto['area_id_exclude']);
        }

        if (isset($dto['search_param']) and $dto['search_param'] != null) {
            $model->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%');
        }

        if (isset($dto['area_location_uuid']) and $dto['area_location_uuid'] != '') {
            $area_location_id = $this->findIdByUuid(AreaLocation::query(), $dto['area_location_uuid']);
            $model->where( 'area_location_id', $area_location_id );

            if (isset($dto['template_exist']) and $dto['template_exist'] == 'true'){
                $model->whereHas('checkUpTemplates', function ($dt) use ($area_location_id) {
                    $dt->where('area_location_id', $area_location_id);
                });
            }

        }

        if (isset($dto['area_uuid']) and $dto['area_uuid'] != '') {
            $model->where('uuid', $dto['area_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = 'Area successfully fetched.';
        $this->results['data'] = $data;
    }
}
