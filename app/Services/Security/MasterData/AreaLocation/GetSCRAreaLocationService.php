<?php

namespace App\Services\Security\MasterData\AreaLocation;

use App\Models\Security\MasterData\AreaLocation;
use App\Models\Site;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetSCRAreaLocationService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'updated_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = AreaLocation::orderBy($dto['sort_by'], $dto['sort_type'])
                    ->withCount('areas');

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['site_uuid']) and $dto['site_uuid'] != '') {
            $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $model->where('site_id', $site_id);
        }

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereHas('site', function ($q) use ($dto) {
                $q->whereIn('site_id', $dto['site_id_in']);
            });
        }

        if (isset($dto['search_param']) and $dto['search_param'] != null) {
            $model->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%');
        }

        if (isset($dto['area_location_uuid']) and $dto['area_location_uuid'] != '') {
            $model->where('uuid', $dto['area_location_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = 'Area Location successfully fetched.';
        $this->results['data'] = $data;
    }
}
